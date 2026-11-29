# Class Diagram: `DetectiveNovel`

The Python file [`DetectiveNovel.py`](./DetectiveNovel.py) defines one class,
`DetectiveNovel`. The objects `novel1`, `novel2`, and `novel3` are instances of
this class created at module level.

```mermaid
classDiagram
    class DetectiveNovel {
        -str __title
        -str __author
        -int __year
        -str __description
        -int __purchase_price
        +__init__(title, author, year, description, purchase_price)
        +get_title() str
        +get_author() str
        +get_year() int
        +get_description() str
        +get_purchase_price() int
        +calculate_selling_price() float
        +display_information() void
    }

    class novel1 {
        <<instance>>
    }

    class novel2 {
        <<instance>>
    }

    class novel3 {
        <<instance>>
    }

    DetectiveNovel <|-- novel1 : instance of
    DetectiveNovel <|-- novel2 : instance of
    DetectiveNovel <|-- novel3 : instance of
```

## Class Details

### Attributes

| Visibility | Attribute | Type | Description |
|---|---|---|---|
| Private | `__title` | `str` | Novel title |
| Private | `__author` | `str` | Author name |
| Private | `__year` | `int` | Publication year |
| Private | `__description` | `str` | Short description of the novel |
| Private | `__purchase_price` | `int` | Purchase price in Indonesian rupiah |

### Methods

| Visibility | Method | Return type | Description |
|---|---|---|---|
| Public | `__init__(title, author, year, description, purchase_price)` | — | Initializes a novel object |
| Public | `get_title()` | `str` | Returns the novel title |
| Public | `get_author()` | `str` | Returns the author name |
| Public | `get_year()` | `int` | Returns the publication year |
| Public | `get_description()` | `str` | Returns the novel description |
| Public | `get_purchase_price()` | `int` | Returns the purchase price |
| Public | `calculate_selling_price()` | `float` | Calculates the selling price after a 20% discount |
| Public | `display_information()` | `void` | Prints the novel information and selling price |

## Relationships and Behavior

- `novel1`, `novel2`, and `novel3` are instances of `DetectiveNovel`.
- Each object stores its own title, author, publication year, description, and purchase price.
- `calculate_selling_price()` applies the formula:

  ```text
  selling price = purchase price - (20% × purchase price)
  ```

- `display_information()` uses `calculate_selling_price()` to print the calculated selling price.
- The module calculates the total purchase price and total selling price by calling methods on all three objects.
