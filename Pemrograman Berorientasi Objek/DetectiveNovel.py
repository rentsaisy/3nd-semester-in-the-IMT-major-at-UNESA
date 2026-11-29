class DetectiveNovel:
    def __init__(self, title, author, year, description, purchase_price):
        self.__title = title
        self.__author = author
        self.__year = year
        self.__description = description
        self.__purchase_price = purchase_price

    # Getter methods
    def get_title(self):
        return self.__title

    def get_author(self):
        return self.__author

    def get_year(self):
        return self.__year

    def get_description(self):
        return self.__description

    def get_purchase_price(self):
        return self.__purchase_price

    # Calculate selling price
    def calculate_selling_price(self):
        return self.__purchase_price - (20 / 100 * self.__purchase_price)

    # Display novel information
    def display_information(self):
        print("Title:", self.__title)
        print("Author:", self.__author)
        print("Publication Year:", self.__year)
        print("Description:", self.__description)
        print("Purchase Price: Rp", self.__purchase_price)
        print("Selling Price: Rp", self.calculate_selling_price())
        print("--------------------------------")


# Create 3 novel objects
novel1 = DetectiveNovel(
    "The Silent Patient",
    "Alex Michaelides",
    2019,
    "A psychological mystery about a woman who suddenly stops speaking.",
    120000
)

novel2 = DetectiveNovel(
    "Murder on the Orient Express",
    "Agatha Christie",
    1934,
    "A detective investigates a murder that happens on a luxury train.",
    100000
)

novel3 = DetectiveNovel(
    "The Hound of the Baskervilles",
    "Arthur Conan Doyle",
    1902,
    "Sherlock Holmes investigates a mysterious case involving a legendary hound.",
    90000
)


# Display information of each novel
print("DETECTIVE NOVEL COLLECTION")
print("================================")

novel1.display_information()
novel2.display_information()
novel3.display_information()


# Calculate total purchase price
total_purchase_price = (
    novel1.get_purchase_price()
    + novel2.get_purchase_price()
    + novel3.get_purchase_price()
)

# Calculate total selling price
total_selling_price = (
    novel1.calculate_selling_price()
    + novel2.calculate_selling_price()
    + novel3.calculate_selling_price()
)

print("Total Purchase Price: Rp", total_purchase_price)
print("Total Selling Price: Rp", total_selling_price)