# Bean There Cafe

A Christmas-themed, server-rendered coffee shop catalog built with PHP and Tailwind CSS v4. Created for a Web Programming activity on PHP fundamentals.

## Features

- Product cards generated from a multidimensional associative array using `foreach`
- Availability badges: Out of Stock (0), Low Stock (1–5), In Stock (6+)
- Catalog summary showing total items and total inventory value
- Custom functions: `formatPrice()`, `totalItems()`, `inventoryValue()`
- Shared header and footer loaded with `require`
- Current year in the footer using `date()`
- Responsive layout with a holiday header

## Built With

- PHP
- Tailwind CSS v4 (browser CDN)
- Google Fonts

## Project Structure

```
├── assets/        # product images
├── header.php    # page head and holiday header
├── footer.php    # footer
└── index.php      # product data, functions and cards
```

## Getting Started

You need PHP (or XAMPP) and an internet connection for Tailwind and the fonts.

1. Clone or download this repository.
2. Open a terminal in the project folder.
3. Run `php -S localhost:8000`.
4. Visit `http://localhost:8000`.

With XAMPP, copy the folder into `htdocs/`, start Apache, then open `http://localhost/<folder-name>/`.
