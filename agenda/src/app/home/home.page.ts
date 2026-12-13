import { Component } from '@angular/core';
import { AccesoServicio } from '../servicios/acceso';
import { NavController } from '@ionic/angular';
import { ModalController } from '@ionic/angular';
import { CuentaPage } from '../cuenta/cuenta.page';

@Component({
  selector: 'app-home',
  templateUrl: 'home.page.html',
  styleUrls: ['home.page.scss'],
  standalone: false,
})
export class HomePage{

  txtusuario:string=''
  txtclave:string=''

  constructor(public servicio:AccesoServicio,
              public navCtrl: NavController,
              public modalCtrl: ModalController)
              {}

  async abrirCuenta() {
    const modal = await this.modalCtrl.create({
      component: CuentaPage,
      cssClass: 'cuenta-modal',
    });

    await modal.present();
  }

  loggin()
  {
    const datos={ accion:'loggin',
                  usuario:this.txtusuario,
                  clave: this.txtclave
                }
    this.servicio.postData(datos).subscribe((res:any)=>{
      if(res.estado)
      {
        this.servicio.crearSesion('cod_persona', res.codigo)
        this.navCtrl.navigateRoot('/menu')
      }
      else
      {
        this.servicio.mostrarMensaje(res.mensaje)
      }
    })
  }

}