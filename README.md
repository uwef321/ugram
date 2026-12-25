# Ugram

A photo sharing app laid out like a contact sheet: photos on black strips, with the ones you like circled in red pencil.

Built with Laravel, Blade and Tailwind CSS.

## What it does

- Post photos with a caption and a place
- Like, save and comment
- Follow people and see their photos in your feed
- Share stories that disappear after a day
- Send direct messages
- Get alerts for likes, comments and new followers

## Run it

You need PHP 8.3 or newer with the GD extension, Composer and Node.js.

```
composer run setup
php artisan storage:link
php artisan db:seed
php artisan serve
```

Open http://localhost:8000 and log in with `demo@example.com` and `password`.

Photos can be up to 8 MB. PHP allows 2 MB by default, so raise `upload_max_filesize` and `post_max_size` in `php.ini` if larger uploads fail.

## Tests

```
composer test
```
