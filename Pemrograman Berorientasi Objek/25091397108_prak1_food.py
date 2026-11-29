class MenuItem:
    def __init__(self, name, price, details):
        self.name = name
        self.price = price
        self.details = details

    def info(self):
        return f"{self.name}: ${self.price} ({self.details})"

    def total_price(self, quantity):
        total = self.price * quantity
        if quantity >= 3:
            total *= 0.9
        return total

menu_items = [
    MenuItem("Sandwich", 5, "330kcal"),
    MenuItem("Chocolate Cake", 4, "450kcal"),
    MenuItem("Cream Puff", 2, "180kcal"),
    MenuItem("Coffee", 3, "180ml"),
    MenuItem("Orange Juice", 2, "350ml"),
    MenuItem("Espresso", 2, "30ml"),
]

for index, menu_item in enumerate(menu_items, start=1):
    print(f"{index}. {menu_item.info()}")

try:
    menu_choice = int(input("Enter menu item number: "))
    quantity = int(input("How many meals would you like to purchase? (10% off for 3 or more): "))

    if not 1 <= menu_choice <= len(menu_items):
        print("Menu unavailable.")
    elif quantity <= 0:
        print("The quantity must be more than 0.")
    else:
        selected_item = menu_items[menu_choice - 1]
        total = selected_item.total_price(quantity)
        print(f"Your total is {total}")
        if quantity >= 3:
            print("You got 10% discount.")
except ValueError:
    print("Input must be a number.")