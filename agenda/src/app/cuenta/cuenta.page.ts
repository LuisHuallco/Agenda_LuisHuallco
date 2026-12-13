import { Component, signal } from '@angular/core';
import { ModalController } from '@ionic/angular';
import { AccesoServicio } from '../servicios/acceso';

@Component({
  selector: 'app-cuenta',
  templateUrl: './cuenta.page.html',
  styleUrls: ['./cuenta.page.scss'],
  standalone: false,
})
export class CuentaPage {
  cedula = '';
  nombre = '';
  apellido = '';
  clave = '';
  correo = '';
  mensaje = signal('');

  constructor(
    public servicio: AccesoServicio,
public modalCtrl: ModalController
  ) {}

  vcedula() {
    if (!this.cedula) {
      this.mensaje.set('');
      return;
    }

    const datos = {
      accion: 'vcedula',
      cedula: this.cedula,
    };

    this.servicio.postData(datos, false).subscribe((res: any) => {
      this.mensaje.set(res.estado ? 'Cédula ya registrada' : '');
    });
  }

  crear() {
    if (!this.cedula || !this.nombre || !this.apellido || !this.clave || !this.correo) {
      this.servicio.mostrarMensaje('Faltan datos');
      return;
    }

    const datos = {
      accion: 'crear',
      cedula: this.cedula,
      nombre: this.nombre,
      apellido: this.apellido,
      clave: this.clave,
      correo: this.correo,
    };

    this.servicio.postData(datos).subscribe((res: any) => {
      this.servicio.mostrarMensaje(res.mensaje);
      if (res.estado) {
this.modalCtrl.dismiss();
      }
    });
  }
}