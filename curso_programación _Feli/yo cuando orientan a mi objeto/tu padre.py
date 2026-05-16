class padre:
    def __init__(self,nombre):
        self.nombre = nombre
    
    def saludar(self):
        print(f"Hola {self.nombre}")

class hijo (padre):
    pass 

roco = padre("Roco")
jr = hijo("Jr") 
print(roco.saludar())
print(jr.saludar())