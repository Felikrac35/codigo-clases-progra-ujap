import tkinter as tk
nombre = str
ventana=tk.Tk()
ventana.title("tu madre tenia")
ventana.geometry ("400x300")
etiqueta = tk.Label(ventana, text="una polla", font=("papyrus",20),width= 80 ,height= 80)
entrada_nombre=tk.Entry(ventana)
entrada_nombre.pack(pady=0,padx=69)
etiqueta.pack(pady=0,padx=67)
def mastrar__datos():
    nombre=entrada_nombre.get()
    etiqueta.config(text=f"hola {nombre} sabias que tu madre tenia un a polla")
    
boton = tk.Button(ventana,text="dime tu nombre",font=("papyrus",20),width= 80 ,height= 80,command=mastrar__datos)
boton.pack(pady=0,padx=0)

ventana.mainloop()