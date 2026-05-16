class Pokemon:
    def __init__(self,nombre,tipo_1,tipo_2,nivel):
        self.nombre = nombre
        self.tipo_1 = tipo_1
        self.tipo_2 = tipo_2
        self.nivel = nivel
    def descripcion(self):
        if self.tipo_2 != " ":
            print(f"el nombre del pokemon es {self.nombre} de tipos {self.tipo_1},{self.tipo_2} y su nivel es {self.nivel}")
        else:
            print(f"el nombre del pokemon es {self.nombre} de tipo {self.tipo_1} y su nivel es {self.nivel}")
class pikachu(Pokemon):
    def __init__(self, nombre, tipo_1, tipo_2, nivel):
        super().__init__(nombre, tipo_1, tipo_2, nivel)

    def ataque(self,n):
        if n == 1:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
        elif self.tipo_2 != " " and n == 2:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_2}")
        
        else:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
class charmander (Pokemon):
    def __init__(self, nombre, tipo_1, tipo_2, nivel):
        super().__init__(nombre, tipo_1, tipo_2, nivel)

    def ataque(self,n):
        if n == 1:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
        elif self.tipo_2 != "" and n == 2:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_2}")
        
        else:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
class bulbasaur(Pokemon):
    def __init__(self, nombre, tipo_1, tipo_2, nivel,n):
        super().__init__(nombre, tipo_1, tipo_2, nivel)

    def ataque(self,n):
        if n == 1:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
        elif self.tipo_2 != "" and n == 2:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_2}")
        
        else:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")    
class eevee(Pokemon):
    def __init__(self, nombre, tipo_1, tipo_2, nivel,):
        super().__init__(nombre, tipo_1, tipo_2, nivel)

    def ataque(self,n):
        if n == 1:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
        elif self.tipo_2 != "" and n == 2:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_2}")
        
        else:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
class squirtle(Pokemon):
    def __init__(self, nombre, tipo_1, tipo_2, nivel,n):
        super().__init__(nombre, tipo_1, tipo_2, nivel)

    def ataque(self,n):
        if n == 1:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")
        elif self.tipo_2 != "" and n == 2:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_2}")
        else:
            return (f"{self.nombre} utilizo un ataque de tipo {self.tipo_1}")