<?php

namespace App\Http\Controllers;

use App\Http\Requests\Messages\StoreMessageRequest;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class MessageController extends Controller
{
    private const PAGE_SIZE = 50;

    private const GROUP_MINUTES = 5;

    public function index(Request $request): View
    {
        return view('messages.index', $this->inbox($request->user()));
    }

    public function show(Request $request, User $user): View
    {
        $me = $request->user();
        abort_if($user->is($me), 404);

        $before = max(0, $request->integer('before'));
        $found = Message::between($me, $user)
            ->when($before, fn ($query) => $query->where('id', '<', $before))
            ->latest('id')
            ->limit(self::PAGE_SIZE + 1)
            ->get();
        $messages = $found->take(self::PAGE_SIZE)->reverse()->values();

        $this->markRead($me, $user);

        return view('messages.show', [
            ...$this->inbox($me),
            'partner' => $user,
            'timeline' => $this->timeline($messages, $user),
            'seenId' => $this->lastSeenId($me, $user),
            'lastId' => $messages->last()->id ?? 0,
            'olderThan' => $found->count() > self::PAGE_SIZE ? $messages->first()->id : null,
            'isHistory' => $before > 0,
        ]);
    }

    public function poll(Request $request, User $user): JsonResponse
    {
        $me = $request->user();
        abort_if($user->is($me), 404);

        $after = max(0, $request->integer('after'));
        $previous = Message::between($me, $user)->where('id', '<=', $after)->latest('id')->first();
        $messages = Message::between($me, $user)
            ->where('id', '>', $after)
            ->oldest('id')
            ->limit(self::PAGE_SIZE)
            ->get();

        if ($messages->isNotEmpty()) {
            $this->markRead($me, $user, $messages->last()->id);
        }

        return response()->json([
            'messages' => $this->timeline($messages, $user, $previous),
            'seen' => $this->lastSeenId($me, $user),
        ]);
    }

    public function store(StoreMessageRequest $request, User $user): JsonResponse|RedirectResponse
    {
        abort_if($user->is($request->user()), 404);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'recipient_id' => $user->id,
            'body' => $request->validated('body'),
        ]);

        return $request->expectsJson()
            ? response()->json(['id' => $message->id], 201)
            : to_route('messages.show', $user);
    }

    private function inbox(User $me): array
    {
        $latestIds = Message::query()
            ->selectRaw('max(id)')
            ->where('sender_id', $me->id)
            ->orWhere('recipient_id', $me->id)
            ->groupByRaw('case when sender_id = ? then recipient_id else sender_id end', [$me->id]);

        $unread = Message::query()
            ->selectRaw('sender_id, count(*) as total')
            ->where('recipient_id', $me->id)
            ->whereNull('read_at')
            ->groupBy('sender_id')
            ->pluck('total', 'sender_id');

        $conversations = Message::query()
            ->with(['sender', 'recipient'])
            ->whereIn('id', $latestIds)
            ->latest('id')
            ->get()
            ->map(function (Message $message) use ($me, $unread) {
                $mine = $message->sender_id === $me->id;
                $partner = $mine ? $message->recipient : $message->sender;

                return [
                    'partner' => $partner,
                    'preview' => ($mine ? 'You: ' : '').$message->body,
                    'sentAt' => $message->created_at,
                    'unread' => $unread->get($partner->id, 0),
                ];
            });

        $quickStarts = $me->following()
            ->whereNotIn('users.id', $conversations->pluck('partner.id'))
            ->orderBy('name')
            ->limit(12)
            ->get();

        return ['conversations' => $conversations, 'quickStarts' => $quickStarts];
    }

    private function timeline(Collection $messages, User $partner, ?Message $previous = null): array
    {
        $timeline = [];

        foreach ($messages as $message) {
            $sentAt = $message->created_at;
            $opensDay = ! $previous?->created_at->isSameDay($sentAt);
            $mine = $message->recipient_id === $partner->id;

            $timeline[] = [
                'id' => $message->id,
                'body' => $message->body,
                'author' => $mine ? 'You' : $partner->name,
                'mine' => $mine,
                'joined' => ! $opensDay
                    && $previous->sender_id === $message->sender_id
                    && $previous->created_at->diffInMinutes($sentAt) < self::GROUP_MINUTES,
                'day' => $opensDay ? $this->dayLabel($sentAt) : null,
                'time' => $sentAt->format('H:i'),
                'sentAt' => $sentAt->toIso8601String(),
            ];

            $previous = $message;
        }

        return $timeline;
    }

    private function dayLabel(Carbon $day): string
    {
        return match (true) {
            $day->isToday() => 'Today',
            $day->isYesterday() => 'Yesterday',
            $day->isCurrentYear() => $day->format('l j F'),
            default => $day->format('j F Y'),
        };
    }

    private function markRead(User $me, User $partner, ?int $upTo = null): void
    {
        Message::query()
            ->where('sender_id', $partner->id)
            ->where('recipient_id', $me->id)
            ->whereNull('read_at')
            ->when($upTo, fn ($query) => $query->where('id', '<=', $upTo))
            ->update(['read_at' => now()]);
    }

    private function lastSeenId(User $me, User $partner): ?int
    {
        return Message::query()
            ->where('sender_id', $me->id)
            ->where('recipient_id', $partner->id)
            ->whereNotNull('read_at')
            ->max('id');
    }
}
