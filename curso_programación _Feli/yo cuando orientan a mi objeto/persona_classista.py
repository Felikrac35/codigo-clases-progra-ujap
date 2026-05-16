
class persona:
    def __init__(self,nombre,edad):
        self.nombre = nombre
        self.edad = edad
    def saludar(self):
        return f"hola {self.nombre} tienes {self.edad} añitos"
    def feliz_dia_de_liberacion_del_huvazo_de_tu_padre(self):
        self.edad +=1
        return f"feliz cumpleaños ahora tengo {self.edad} años"
    
carlos = persona("Carlos",20)
print(carlos.saludar())
print(carlos.feliz_dia_de_liberacion_del_huvazo_de_tu_padre())