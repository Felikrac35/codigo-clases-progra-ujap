paginas= int
titulo = str
autor = str
pagina_actual = int
class libro:

    def __init__(self,paginas,titulo,autor,pagina_actual):
        self.paginas = paginas
        self.titulo = titulo
        self.autor = autor
        self.pagina_actual = 0
        
    def leer(self,paginas):
         self.pagina_actual += paginas
         if self.pagina_actual > self.paginas :
             self.pagina_actual = self.paginas
         return f"leistes {paginas} y vas en la pagina {self.pagina_actual} de {self.paginas} "

    def info(self):
        return f"el titulo de libro es {self.titulo} el autor es {self.autor} y tiene {self.paginas}"
 
    
divina_comedia = libro(500,"Divina Comedia","Dante",0)
print(divina_comedia.leer(166))
print(divina_comedia.leer(366))
print(divina_comedia.info())