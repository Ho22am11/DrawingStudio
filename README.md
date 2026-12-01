<div align="center">

# ShapeLab

**A practical Laravel learning repository for mastering Software Design Patterns, starting with the Factory Method Pattern through a Drawing Application domain.**

![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-%5E13.17-FF2D20?style=flat-square&logo=laravel&logoColor=white)

</div>

---

## Table of Contents

- [About The Project](#about-the-project)
- [Design Patterns](#design-patterns)
  - [The Factory Method Pattern](#the-factory-method-pattern)
  - [Problem It Solves](#problem-it-solves)
  - [Implementation in ShapeLab](#implementation-in-shapelab)
  - [Class Diagram](#class-diagram)
  - [Object Creation Flow](#object-creation-flow)
- [Project Structure](#project-structure)
- [Installation & Setup](#installation--setup)
- [Usage Examples](#usage-examples)
- [Learning Objectives](#learning-objectives)
- [Future Improvements](#future-improvements)
- [Contributing](#contributing)
- [License](#license)

---

## About The Project

**ShapeLab** is an educational Laravel project built to study and practice object-oriented software design patterns in a real framework context rather than isolated single-file scripts.

Instead of focusing purely on theory, ShapeLab applies patterns to a **Drawing Application** domain where geometric shapes (`Circle`, `Square`, and `Rectangle`) are represented as domain models and created through dedicated drawing services. The repository starts with the **Factory Method Design Pattern** and provides a clean foundation for introducing additional creational, structural, and behavioral patterns over time.

---

## Design Patterns

### The Factory Method Pattern

The **Factory Method** is a creational design pattern that defines an interface (or abstract method) for creating an object in a base creator class, while deferring the exact class instantiation to subclasses.

Instead of calling `new Circle()` or `new Square()` directly inside shared application workflows, the base creator delegates instantiation to a factory method (`createShape()`), enabling the shared workflow (`drawShape()`) to operate polymorphically on the abstract `Shape` contract.

### Problem It Solves

In a growing drawing application, instantiating concrete shape classes directly inside controllers or business logic creates several problems:

- **Tight Coupling:** Application logic becomes directly dependent on every concrete shape class (`Circle`, `Square`, etc.).
- **Fragile Conditional Logic:** Adding a new shape requires modifying existing `if`/`match` blocks scattered across business methods.
- **Violation of the Open/Closed Principle:** Core drawing workflows cannot be extended with new shape types without editing existing drawing code.

By separating **what gets drawn** (`Drawing::drawShape()`) from **which shape gets instantiated** (`createShape()` in each subclass), new shapes can be introduced by adding new product and creator subclasses without modifying the abstract creator's drawing logic.

### Implementation in ShapeLab

ShapeLab implements the classic four Factory Method participants alongside a static factory dispatcher (`ShapeFactory`) and controller entry point (`DrawController`):

| Pattern Role | Class | File | Responsibility |
| :--- | :--- | :--- | :--- |
| **Product** | `App\Abstracts\Shape` | [`app/Abstracts/Shape.php`](app/Abstracts/Shape.php) | Abstract Eloquent model declaring `abstract public function draw()` and a concrete `copy()` helper via `$this->replicate()`. |
| **Concrete Product** | `App\Models\Circle` | [`app/Models/Circle.php`](app/Models/Circle.php) | Implements `draw()` for a circle (`color: white`, `borderWidth: 1px`, `position: 100px, 100px`). |
| **Concrete Product** | `App\Models\Regtangle` | [`app/Models/Regtangle.php`](app/Models/Regtangle.php) | Implements `draw()` for a rectangle (`color: white`, `borderWidth: 2px`, `position: 100px, 150px`). |
| **Concrete Product** | `App\Models\Square` | [`app/Models/Square.php`](app/Models/Square.php) | Implements `draw()` for a square (`color: white`, `borderWidth: 4px`, `position: 150px, 150px`). |
| **Creator** | `App\Services\Drawing` | [`app/Services/Drawing.php`](app/Services/Drawing.php) | Declares the abstract factory method `createShape()` and implements `drawShape()`, which calls `createShape()` and then `$shape->draw()`. |
| **Concrete Creator** | `App\Services\CircleDrawing` | [`app/Services/CircleDrawing.php`](app/Services/CircleDrawing.php) | Overrides `createShape()` to return `new Circle()`. |
| **Concrete Creator** | `App\Services\RectangleDrawing` | [`app/Services/RectangleDrawing.php`](app/Services/RectangleDrawing.php) | Overrides `createShape()` to instantiate the rectangle product (see note below). |
| **Concrete Creator** | `App\Services\SquareDrawing` | [`app/Services/SquareDrawing.php`](app/Services/SquareDrawing.php) | Overrides `createShape()` to return `new Square()`. |
| **Creator Resolver** | `App\Factories\ShapeFactory` | [`app/Factories/ShapeFactory.php`](app/Factories/ShapeFactory.php) | Static helper (`createShape($shapeType)`) that maps `'circle'`, `'rectangle'`, and `'square'` to the corresponding Concrete Creator instance. |
| **Client** | `App\Http\Controllers\DrawController` | [`app/Http/Controllers/DrawController.php`](app/Http/Controllers/DrawController.php) | Entry-point controller (`Logic(Request $request)`) demonstrating resolution via `ShapeFactory` and execution of `drawShape()`. |

> [!NOTE]
> `ShapeFactory` functions as a **Simple Factory** that selects which **Concrete Creator** (`Drawing` subclass) to instantiate from a string identifier, while `Drawing` and its subclasses implement the **Factory Method** pattern that produces `Shape` models.

### Class Diagram

```mermaid
classDiagram
    direction TB

    class Shape {
        <<abstract>>
        +draw()*
        +copy()
    }

    class Circle {
        #fillable : array
        +draw()
    }

    class Regtangle {
        #fillable : array
        +draw()
    }

    class Square {
        #fillable : array
        +draw()
    }

    class Drawing {
        <<abstract>>
        +drawShape()
        +createShape()*
    }

    class CircleDrawing {
        +createShape()
    }

    class RectangleDrawing {
        +createShape()
    }

    class SquareDrawing {
        +createShape()
    }

    class ShapeFactory {
        +createShape(shapeType)$
    }

    class DrawController {
        +Logic(request)
    }

    Shape <|-- Circle
    Shape <|-- Regtangle
    Shape <|-- Square

    Drawing <|-- CircleDrawing
    Drawing <|-- RectangleDrawing
    Drawing <|-- SquareDrawing

    Drawing ..> Shape : uses
    CircleDrawing ..> Circle : creates
    RectangleDrawing ..> Regtangle : creates
    SquareDrawing ..> Square : creates

    ShapeFactory ..> CircleDrawing : instantiates
    ShapeFactory ..> RectangleDrawing : instantiates
    ShapeFactory ..> SquareDrawing : instantiates

    DrawController ..> ShapeFactory : resolves creator
```

> [!NOTE]
> `App\Abstracts\Shape` extends Laravel's `Illuminate\Database\Eloquent\Model`. Also note that in the current codebase, `app/Models/Regtangle.php` defines `App\Models\Regtangle`, whereas `app/Services/RectangleDrawing.php` currently imports and instantiates `App\Models\Retangle`.

### Object Creation Flow

When a shape is drawn through the Factory Method architecture, execution follows these steps:

1. **Select the Concrete Creator:** Either the caller instantiates a Concrete Creator directly (e.g., `new CircleDrawing()`), or `ShapeFactory::createShape($shapeType)` matches `'circle'`, `'rectangle'`, or `'square'` and returns the matching `Drawing` subclass (throwing `\Exception` for invalid types).
2. **Invoke the Creator's Operation:** The client calls `$drawing->drawShape()` on the abstract `Drawing` interface without needing to know which Concrete Creator it received.
3. **Execute the Factory Method:** Inside `Drawing::drawShape()`, `$this->createShape()` runs polymorphically on the Concrete Creator (for example, `CircleDrawing::createShape()`), instantiating and returning a Concrete Product (`new Circle()`).
4. **Operate on the Abstract Product:** `Drawing::drawShape()` calls `$shape->draw()` on the returned `Shape` instance.
5. **Persist Shape Attributes:** The Concrete Product's `draw()` implementation populates its attributes (`color`, `borderWidth`, `position`) via `$this->fill([...])` and calls `->save()` through Eloquent.

---

## Project Structure

The custom domain classes live inside `app/` alongside the standard Laravel 13 application skeleton:

```text
draw/
├── app/
│   ├── Abstracts/
│   │   └── Shape.php                  # Abstract Product (extends Eloquent Model)
│   ├── Factories/
│   │   └── ShapeFactory.php           # Static resolver returning Concrete Creators
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php         # Base Laravel controller
│   │       └── DrawController.php     # Prototype controller demonstrating draw flow
│   ├── Models/
│   │   ├── Circle.php                 # Concrete Product: Circle
│   │   ├── Regtangle.php              # Concrete Product: Regtangle
│   │   ├── Square.php                 # Concrete Product: Square
│   │   └── User.php                   # Default Laravel User model
│   ├── Providers/
│   │   └── AppServiceProvider.php     # Application service provider
│   └── Services/
│       ├── Drawing.php                # Abstract Creator (defines drawShape & createShape)
│       ├── CircleDrawing.php          # Concrete Creator for Circle
│       ├── RectangleDrawing.php       # Concrete Creator for Rectangle
│       └── SquareDrawing.php          # Concrete Creator for Square
├── database/
│   ├── factories/                     # Default Laravel factories (UserFactory)
│   ├── migrations/                    # Default Laravel migrations (users, cache, jobs)
│   └── seeders/                       # Default DatabaseSeeder
├── resources/
│   └── views/
│       └── welcome.blade.php          # Default welcome view
├── routes/
│   ├── console.php                    # Artisan console commands
│   └── web.php                        # Web routes (currently only '/')
├── tests/
│   ├── Feature/                       # Pest feature tests
│   └── Unit/                          # Pest unit tests
├── .env.example                       # Environment variable template (MySQL db: draw)
├── composer.json                      # PHP ^8.3 & Laravel ^13.17 dependencies
└── package.json                       # Vite & Tailwind CSS asset configuration
```

---

## Installation & Setup

### Prerequisites

Ensure the following tools are installed on your machine (matching `composer.json` and `package.json`):

- **PHP** `^8.3`
- **Composer** (2.x recommended)
- **MySQL** (default connection in `.env.example`, or SQLite if preferred)
- **Node.js & npm** (optional, for building Vite / Tailwind CSS assets)

### Setup Steps

1. **Clone the repository**

   ```bash
   git clone https://github.com/Ho22am11/DrawingStudio.git
   cd DrawingStudio
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Configure environment variables**

   Copy `.env.example` to `.env` and generate the application key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update your database settings in `.env`. By default, `.env.example` configures MySQL with a `draw` database:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=draw
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create the database and run migrations**

   Create the `draw` database in MySQL, then run Laravel's existing migrations (`users`, `cache`, and `jobs`):

   ```bash
   php artisan migrate
   ```

   > [!IMPORTANT]
   > Custom migrations for shape tables (e.g., `circles`, `squares`, `regtangles`) are not yet included in `database/migrations/`. Calling `Shape::draw()` currently executes Eloquent `->save()`, which requires corresponding database tables before runtime persistence will succeed.

5. **Install frontend dependencies (optional)**

   ```bash
   npm install
   npm run build
   ```

6. **Run the local development server**

   ```bash
   php artisan serve
   ```

   Alternatively, `composer.json` includes a `dev` script (`composer run dev`) that launches `php artisan serve`, `php artisan queue:listen --tries=1`, and `npm run dev` concurrently, as well as a `setup` script (`composer run setup`).

---

## Usage Examples

### 1. Instantiating a Concrete Creator Directly

You can instantiate any Concrete Creator (`CircleDrawing` or `SquareDrawing`) and call `drawShape()`:

```php
use App\Services\CircleDrawing;

$drawing = new CircleDrawing();
$drawing->drawShape();
```

**What happens internally:**

1. `$drawing->drawShape()` runs the template method defined on `App\Services\Drawing`.
2. `Drawing::drawShape()` calls `$this->createShape()`, which dispatches to `CircleDrawing::createShape()` and returns `new App\Models\Circle()`.
3. `Drawing::drawShape()` then invokes `$shape->draw()` on that `Circle` instance.
4. `Circle::draw()` calls `$this->fill(['color' => 'white', 'borderWidth' => '1px', 'position' => '100px, 100px'])->save()`.

### 2. Resolving a Concrete Creator via `ShapeFactory`

`App\Factories\ShapeFactory` maps a string type to its Concrete Creator:

```php
use App\Factories\ShapeFactory;

$drawing = ShapeFactory::createShape('square'); // Returns App\Services\SquareDrawing
$drawing->drawShape();
```

**What happens internally:**

1. `ShapeFactory::createShape('square')` matches `'square'` and returns a `new SquareDrawing()` instance (unsupported values throw `\Exception("Invalid shape type: ...")`).
2. Calling `$drawing->drawShape()` invokes `SquareDrawing::createShape()`, creating `new App\Models\Square()`.
3. `Square::draw()` fills `color => 'white'`, `borderWidth => '4px'`, and `position => '150px, 150px'`, then calls `->save()`.

### 3. Controller Usage (`DrawController`)

The repository includes [`app/Http/Controllers/DrawController.php`](app/Http/Controllers/DrawController.php) showing the intended controller flow:

```php
public function Logic(Request $request)
{
    $shape_type = $request->shape;

    $shape = App(ShapeFactory::class)->createShape($shape_type);

    $shape->drawShape($shape);

    $copy = $shape->copy();

    $copy->color = 'black';

    $copy->save();
}
```

> [!WARNING]
> **Prototype Status Notes:** The codebase is currently an early-stage prototype with several unfinished pieces that must be addressed before `DrawController::Logic()` or `'rectangle'` can execute end-to-end:
> - **No routes wired yet:** `routes/web.php` currently defines only the default `/` welcome route.
> - **Missing shape migrations:** Shape database tables do not exist in `database/migrations/` yet.
> - **`Regtangle` / `Retangle` mismatch:** `app/Models/Regtangle.php` defines `App\Models\Regtangle`, while `app/Services/RectangleDrawing.php` imports and instantiates `App\Models\Retangle`.
> - **`Circle::$fillable` typo:** `Circle` lists `'postion'` in `$fillable`, whereas `Circle::draw()` passes `'position'`.
> - **Return value in `Drawing::drawShape()`:** `drawShape()` currently returns `void` rather than the created `Shape` model, so `$shape` in `DrawController::Logic()` holds the `Drawing` creator instance rather than a `Shape` instance when calling `$shape->copy()`.

---

## Learning Objectives

Working through this codebase reinforces the following core Object-Oriented Design principles:

- **Object-Oriented Programming (OOP):** Modeling domain entities (`Circle`, `Regtangle`, `Square`) and operational services (`Drawing` creators) as focused classes with clear responsibilities.
- **Abstraction:** Defining behavioral contracts through abstract base classes (`Shape::draw()` and `Drawing::createShape()`), separating interface from implementation.
- **Inheritance:** Reusing common structure and capabilities across subclasses (`Shape` extending Eloquent `Model` and inheriting `copy()`; concrete drawing classes extending `Drawing::drawShape()`).
- **Polymorphism:** Executing `$shape->draw()` and `$this->createShape()` transparently without type-checking concrete classes inside `Drawing::drawShape()`.
- **Loose Coupling:** Decoupling the drawing workflow in `Drawing` from concrete model instantiation, and centralizing creator selection in `ShapeFactory`.
- **Factory Method Design Pattern:** Understanding how subclasses override a factory method (`createShape()`) to control which concrete product a base workflow creates.

---

## Future Improvements

Planned enhancements and cleanups for continuing the project include:

- **Resolve current prototype issues:**
  - Rename `Regtangle` / `Retangle` consistently to `Rectangle` across `app/Models/` and `RectangleDrawing.php`.
  - Fix `'postion'` to `'position'` in `Circle::$fillable`.
  - Return the instantiated `Shape` from `Drawing::drawShape()` so callers (like `DrawController`) can invoke `$shape->copy()` on the created product.
  - Call `ShapeFactory::createShape()` statically and remove the unused argument in `drawShape($shape)`.
- **Database & HTTP Layer:**
  - Add database migrations for persisting drawn shapes and wire `routes/web.php` endpoints with request validation.
  - Accept dynamic shape attributes (color, border width, position) instead of hardcoded defaults.
- **Automated Testing:**
  - Add Pest unit and feature tests in `tests/Unit/` and `tests/Feature/` covering `ShapeFactory`, Concrete Creators, and controller endpoints.
- **Additional Design Patterns:**
  - Formalize the **Prototype Pattern** around `Shape::copy()` (`replicate()`).
  - Introduce new branches or modules for patterns such as **Abstract Factory**, **Builder**, **Strategy**, or **Decorator**.

---

## Contributing

Contributions and extensions for learning purposes are welcome.

### Adding a New Shape (Factory Method Extension)

1. **Create a Concrete Product** in `app/Models/` extending `App\Abstracts\Shape` and implementing `draw()`.
2. **Create a Concrete Creator** in `app/Services/` extending `App\Services\Drawing` and implementing `createShape()` to return your new shape model.
3. **Register the Creator** in `App\Factories\ShapeFactory::createShape()` by adding a new `match` arm.

### Adding a New Design Pattern

1. Organize new pattern abstractions, implementations, and services into clear namespaces under `app/`.
2. Add tests with Pest (`tests/Unit/` or `tests/Feature/`) and format code with Laravel Pint:

   ```bash
   ./vendor/bin/pint
   composer test
   ```

3. Fork the repository, create a feature branch, commit your changes, and open a pull request describing the pattern and its implementation.

---

## License

No standalone `LICENSE` file is currently present in this repository, so a project license has not yet been formally selected.

*(Note: `composer.json` currently contains `"license": "MIT"` inherited from the default Laravel application skeleton.)*
