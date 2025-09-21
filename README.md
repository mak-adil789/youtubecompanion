# YouTube Companion Dashboard

A mini-dashboard that connects to the YouTube API and helps users manage their uploaded videos in detail.

## Project Overview

This application allows users to:
- View details about their uploaded YouTube videos
- Comment on videos and reply to comments
- Change video titles and descriptions
- Delete their comments
- Store notes about videos for future improvements

## Build/Configuration Instructions

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js and npm
- MySQL or SQLite database
- YouTube API credentials

### Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd youtubecompanion
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Create environment file:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Configure your database in the `.env` file:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=youtubecompanion
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Configure YouTube API credentials in the `.env` file:
   ```
   YOUTUBE_API_KEY=your-api-key
   YOUTUBE_CLIENT_ID=your-client-id
   YOUTUBE_CLIENT_SECRET=your-client-secret
   YOUTUBE_REDIRECT_URI=http://localhost:8000/auth/youtube/callback
   ```

8. Run database migrations:
   ```bash
   php artisan migrate
   ```

9. Build assets:
   ```bash
   npm run build
   ```

10. Start the development server:
    ```bash
    php artisan serve
    ```

### Development Environment

For development, you can use the following command to start all services:

```bash
composer dev
```

This will start:
- Laravel development server
- Queue worker
- Log watcher
- Vite development server

## Testing Information

### Running Tests

To run all tests:

```bash
php artisan test
```

Or using the composer script:

```bash
composer test
```

To run specific test suites:

```bash
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

To run a specific test file:

```bash
php artisan test tests/Unit/YouTubeVideoTest.php
```

### Creating Tests

#### Unit Tests

Unit tests should be placed in the `tests/Unit` directory and extend `PHPUnit\Framework\TestCase`:

```php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_example(): void
    {
        $this->assertTrue(true);
    }
}
```

#### Feature Tests

Feature tests should be placed in the `tests/Feature` directory and extend `Tests\TestCase`:

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
```

### Database Testing

For tests that require database interactions, use the `RefreshDatabase` trait:

```php
<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        // Test code that interacts with the database
    }
}
```

## API Endpoints

The application will provide the following API endpoints:

### Authentication
- `GET /auth/youtube` - Redirect to YouTube OAuth
- `GET /auth/youtube/callback` - Handle YouTube OAuth callback

### Videos
- `GET /api/videos` - Get all videos
- `GET /api/videos/{id}` - Get video details
- `PUT /api/videos/{id}` - Update video title and description

### Comments
- `GET /api/videos/{id}/comments` - Get comments for a video
- `POST /api/videos/{id}/comments` - Add a comment to a video
- `POST /api/comments/{id}/replies` - Reply to a comment
- `DELETE /api/comments/{id}` - Delete a comment

### Notes
- `GET /api/videos/{id}/notes` - Get notes for a video
- `POST /api/videos/{id}/notes` - Add a note to a video
- `PUT /api/notes/{id}` - Update a note
- `DELETE /api/notes/{id}` - Delete a note

## Database Schema

### users
- `id` - bigint, primary key
- `name` - varchar(255)
- `email` - varchar(255), unique
- `email_verified_at` - timestamp, nullable
- `password` - varchar(255)
- `remember_token` - varchar(100), nullable
- `created_at` - timestamp, nullable
- `updated_at` - timestamp, nullable
- `youtube_token` - text, nullable
- `youtube_refresh_token` - text, nullable
- `youtube_token_expires_at` - timestamp, nullable

### videos
- `id` - bigint, primary key
- `user_id` - bigint, foreign key
- `youtube_id` - varchar(255), unique
- `title` - varchar(255)
- `description` - text, nullable
- `published_at` - timestamp
- `thumbnail_url` - varchar(255), nullable
- `created_at` - timestamp, nullable
- `updated_at` - timestamp, nullable

### comments
- `id` - bigint, primary key
- `user_id` - bigint, foreign key
- `video_id` - bigint, foreign key
- `youtube_id` - varchar(255), unique, nullable
- `parent_id` - bigint, foreign key, nullable
- `content` - text
- `created_at` - timestamp, nullable
- `updated_at` - timestamp, nullable

### notes
- `id` - bigint, primary key
- `user_id` - bigint, foreign key
- `video_id` - bigint, foreign key
- `content` - text
- `created_at` - timestamp, nullable
- `updated_at` - timestamp, nullable

### event_logs
- `id` - bigint, primary key
- `user_id` - bigint, foreign key, nullable
- `event_type` - varchar(255)
- `resource_type` - varchar(255), nullable
- `resource_id` - varchar(255), nullable
- `data` - json, nullable
- `created_at` - timestamp, nullable

## Code Style and Development Guidelines

### PHP Code Style

This project follows the PSR-12 coding standard and the PSR-4 autoloading standard. You can check your code style with:

```bash
./vendor/bin/pint --test
```

To automatically fix code style issues:

```bash
./vendor/bin/pint
```

### JavaScript Code Style

For JavaScript, we use ESLint and Prettier. Check your code with:

```bash
npm run lint
```

### Commit Guidelines

- Use descriptive commit messages
- Prefix commits with the type of change:
  - `feat:` for new features
  - `fix:` for bug fixes
  - `docs:` for documentation changes
  - `style:` for code style changes
  - `refactor:` for code refactoring
  - `test:` for adding or modifying tests
  - `chore:` for maintenance tasks

### Pull Request Process

1. Ensure all tests pass
2. Update documentation if necessary
3. Describe the changes in the pull request description
4. Request a review from at least one team member

## Deployment

This application can be deployed to various platforms. Here are instructions for some popular options:

### Heroku

1. Create a new Heroku app:
   ```bash
   heroku create youtubecompanion
   ```

2. Add the necessary buildpacks:
   ```bash
   heroku buildpacks:add heroku/php
   heroku buildpacks:add heroku/nodejs
   ```

3. Add a PostgreSQL database:
   ```bash
   heroku addons:create heroku-postgresql:hobby-dev
   ```

4. Set the environment variables:
   ```bash
   heroku config:set APP_KEY=$(php artisan key:generate --show)
   heroku config:set APP_ENV=production
   heroku config:set APP_DEBUG=false
   heroku config:set YOUTUBE_API_KEY=your-api-key
   heroku config:set YOUTUBE_CLIENT_ID=your-client-id
   heroku config:set YOUTUBE_CLIENT_SECRET=your-client-secret
   heroku config:set YOUTUBE_REDIRECT_URI=https://youtubecompanion.herokuapp.com/auth/youtube/callback
   ```

5. Deploy the application:
   ```bash
   git push heroku main
   ```

6. Run the migrations:
   ```bash
   heroku run php artisan migrate
   ```

### Render

1. Create a new Web Service on Render.
2. Connect your GitHub repository.
3. Configure the service:
   - Build Command: `composer install && npm install && npm run build`
   - Start Command: `php artisan serve --host 0.0.0.0 --port $PORT`
4. Add environment variables in the Render dashboard.
5. Set up a PostgreSQL database in the Render dashboard.
6. Deploy the application.

### Vercel

For Vercel deployment, you'll need to use a custom runtime or a serverless adapter for Laravel. The [Laravel Vercel](https://github.com/juicyfx/vercel-php) package can help with this.

### Netlify

Netlify is primarily for static sites, but you can use it with Laravel by setting up a serverless function or using a service like Laravel Forge for the backend.

### Cloudflare

Cloudflare Pages can be used for the frontend, while Cloudflare Workers can handle the backend API. You'll need to adapt the application for this architecture.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
