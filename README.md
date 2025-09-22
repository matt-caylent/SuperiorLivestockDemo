# Todo List Demo App

A simple Todo List application built for Q Developer demonstration.

## Tech Stack
- **Backend**: PHP with SQLite
- **Frontend**: HTML, CSS, JavaScript
- **Database**: SQLite

## Project Structure
```
/
├── backend/          # PHP API files
├── frontend/         # HTML, CSS, JS files
├── database/         # SQLite database
└── README.md
```

## Setup Instructions
1. Ensure PHP is installed locally
2. Start PHP development server: `php -S localhost:8000 -t backend/`
3. Open `http://localhost:8000` in your browser

## API Endpoints
- `GET /api/todos.php` - Get all todos
- `POST /api/todos.php` - Create new todo
- `PUT /api/todos.php?id={id}` - Update todo
- `DELETE /api/todos.php?id={id}` - Delete todo