# Parent Class
class Enemy:
    def __init__(self, name, hp, attackPoint):
        self.name = name
        self.hp = hp
        self.attackPoint = attackPoint

    def attack(self):
        print(self.name, "attacks with", self.attackPoint, "damage!")


# Child Class: Zombie
class Zombie(Enemy):
    def walk(self):
        print(self.name, "is walking.")


# Child Class: Pocong
class Pocong(Enemy):
    def jump(self):
        print(self.name, "is jumping.")


# Child Class: Burung
class Burung(Enemy):
    def fly(self):
        print(self.name, "is flying.")

    def walk(self):
        print(self.name, "is walking.")

    def jump(self):
        print(self.name, "is jumping.")


# Create objects
zombie = Zombie("Zombie", 100, 20)
pocong = Pocong("Pocong", 120, 25)
burung = Burung("Burung", 80, 15)


# Display Zombie actions
print("=== Zombie ===")
zombie.attack()
zombie.walk()

# Display Pocong actions
print("\n=== Pocong ===")
pocong.attack()
pocong.jump()

# Display Burung actions
print("\n=== Burung ===")
burung.attack()
burung.fly()
burung.walk()
burung.jump()