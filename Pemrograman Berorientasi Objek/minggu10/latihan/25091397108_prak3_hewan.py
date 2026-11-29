class Hewan:
    def bersuara(self):
        print("Hewan bersuara...")


class Kucing(Hewan):
    def bersuara(self):
        print("Kucing: Meong...")


class Anjing(Hewan):
    def bersuara(self):
        print("Anjing: Guk guk...")


class Burung(Hewan):
    def bersuara(self):
        print("Burung: Cuit cuit...")


# List berisi beberapa objek hewan
daftar_hewan = [Kucing(), Anjing(), Burung()]

# Memanggil method yang sesuai untuk setiap objek
for h in daftar_hewan:
    h.bersuara()
