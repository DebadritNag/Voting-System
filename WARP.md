# WARP.md

This file provides guidance to WARP (warp.dev) when working with code in this repository.

Project overview
- Laravel 12 application with Blade views and a Vite/Tailwind/Alpine.js frontend.
- Core domains: Elections, Candidates, Votes, Reports, and a simple keyword-based Chat assistant.
- Auth via Laravel Breeze; role-based access enforced by custom middleware (role.admin, role.voter) and authorization checks in controllers.
- Tests use PHPUnit with an in-memory SQLite database.

Commands
- First-time setup
  ```bash path=null start=null
  composer run setup
  ```
  This installs PHP deps, creates .env, generates APP_KEY, runs migrations, installs Node deps, and builds assets.

- Start full dev stack (app server, queue listener, logs, Vite)
  ```bash path=null start=null
  composer run dev
  ```

- Run backend only / assets only
  ```bash path=null start=null
  php artisan serve
  npm run dev
  npm run build
  ```

- Database
  ```bash path=null start=null
  php artisan migrate
  php artisan migrate:refresh
  ```

- Tests
  ```bash path=null start=null
  # All tests
  composer run test

  # Single file
  php artisan test tests/Feature/ExampleTest.php

  # Single test method (by filter)
  php artisan test --filter TestMethodName
  ```

- Lint/format (Laravel Pint)
  ```bash path=null start=null
  # Check only
  composer exec pint -- --test
  
  # Auto-fix
  composer exec pint
  ```

Architecture and structure
- Routing
  - routes/web.php defines web UI, admin, voter, and chat endpoints; routes/auth.php contains authentication flows.
  - Middleware: verify.email.if.required, role.admin, role.voter are applied at route level to guard access.

- Controllers
  - DashboardController: selects admin vs voter dashboard based on user.role and aggregates metrics (participation, recent votes).
  - ElectionController: CRUD for elections; admin-only for mutations; eager-loads candidates and votes.
  - VoteController: JSON endpoints to cast a vote and fetch results; validates election status, candidate membership, and prevents duplicate votes per voter.
  - ReportController: lets authenticated users submit reports; admin can list/show/update status via web views; authorization asserted.
  - ChatController: keyword matching backed by ChatResponse records; logs interactions to ChatLog; admin CRUD for responses.

- Models and relationships
  - Election hasMany Candidate and Vote; Candidate hasMany Vote and belongsTo Election; Vote belongsTo Election, Candidate, and User (as voter); Report belongsTo User; ChatLog belongsTo User; ChatResponse stores keyword/response pairs.
  - Dates are casted where relevant; fillable attributes are defined on each model.

- Views and frontend
  - Blade views under resources/views with admin/, voter/, elections/, auth/, layouts/, components/.
  - Vite inputs: resources/css/app.css and resources/js/app.js (vite.config.js). Tailwind scans Blade, compiled views, and pagination templates (tailwind.config.js).

- Background jobs and logging
  - Queue connection defaults to database (see .env.example); composer run dev starts queue:listen.
  - Real-time logs via laravel/pail are included in the dev script.

- Testing setup
  - phpunit.xml configures APP_ENV=testing and uses SQLite :memory:, so tests are isolated and fast. Feature and Unit suites live under tests/Feature and tests/Unit.

Conventions and notes
- Code style is enforced with Laravel Pint (see commands above). The repository’s .editorconfig sets LF line endings and 4-space indentation.
- Frontend dependencies and scripts are in package.json; only dev and build are defined (linting is not configured for JS/CSS in this repo).
