costo = int
cant_camisa = int
cant_camisa = 0
cant_camisa = int(input("indique cuantas camisas quiere comprar: "))
if cant_camisa>= 3:
      costo=10 * cant_camisa
      print("su pago total es " +str(costo) + "$")
else:
            costo=12 * cant_camisa
            print("su pago total es " +str(costo) + "$")