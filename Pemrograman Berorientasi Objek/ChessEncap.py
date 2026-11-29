class ChessPiece:
    def __init__(self, name, color, position):
        self.name = name
        self._color = color
        self.__position = position

    # 1. Getter for position
    def get_position(self):
        return self.__position

    # 2. Setter for position
    def set_position(self, position):
        self.__position = position

    # 3. Getter for color
    def get_color(self):
        return self._color

    # 4. Setter for color
    def set_color(self, color):
        self._color = color

    # 5. Move the chess piece
    def move(self, position):
        self.__position = position
        print(self.name, "moved to", position)

    # 6. Display piece information
    def show_info(self):
        print("Piece:", self.name)
        print("Color:", self._color)
        print("Position:", self.__position)


piece = ChessPiece("Knight", "White", "b1")

# Acc public attribute
print("Piece Name:", piece.name)

# Acc protected attribute
print("Color:", piece._color)

# Acc private attribute using get
print("Position:", piece.get_position())

# Display info
print("\nChess Piece Information:")
piece.show_info()

# Move to
piece.move("c3")

# Display new position
print("New Position:", piece.get_position())

# ==== Testing ====
class TestChessPiece:
    def test_private(self, piece):
        print(piece.__position)

piece = ChessPiece("Knight", "White", "b1")

test = TestChessPiece()
test.test_private(piece)