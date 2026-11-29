class Transportasi:
    def bergerak(self):
        print("Transportasi sedang bergerak.")


class Mobil(Transportasi):
    def bergerak(self):
        print("Mobil bergerak di jalan raya.")


class Kapal(Transportasi):
    def bergerak(self):
        print("Kapal bergerak di air.")


class Pesawat(Transportasi):
    def bergerak(self):
        print("Pesawat bergerak di udara.")


daftar_transportasi = [Mobil(), Kapal(), Pesawat()]

for transportasi in daftar_transportasi:
    transportasi.bergerak()
