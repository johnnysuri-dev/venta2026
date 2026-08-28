 <div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header">
     <h1>
       Gestionar Usuarios
     </h1>
     <ol class="breadcrumb">
       <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
       <li><a href="#">Gestionar Usuarios</a></li>
       <li class="active">Lista de usuarios</li>
     </ol>
   </section>

   <!-- Main content -->
   <section class="content">

     <!-- Default box -->
     <div class="box">
       <div class="box-header with-border">
         <!--agrgar el booton de modal-->
         <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-default">
           Agregar usuario
         </button>
         <!--carrar el booton de modal-->
         <div class="box-tools pull-right">
           <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip"
             title="Collapse">
             <i class="fa fa-minus"></i></button>
           <button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove">
             <i class="fa fa-times"></i></button>
         </div>
       </div>
       <div class="box-body">
         <div class="box-body">
           <table class="table table-bordered table-striped dt-responsive tablas" width="100%">
             <thead>
               <tr>
                 <th style="width:10px">#</th>
                 <th>Nombre</th>
                 <th>Usuario</th>
                 <th>Foto</th>
                 <th>Perfil</th>
                 <th>Estado</th>
                 <th>Último login</th>
                 <th>Acciones</th>
               </tr>
             </thead>
             <?php
              $item = null;
              $valor = null;
              $usuarios = ControladorUsuarios::ctrMostrarUsuarios($item, $valor);
              foreach ($usuarios as $key => $value) {
                echo ' <tr>
                  <td>1</td>
                  <td>' . $value["nombre"] . '</td>
                  <td>' . $value["usuario"] . '</td>';
                if ($value["foto"] != "") {
                  echo '<td><img src="' . $value["foto"] . '" class="img-thumbnail" width="40px"></td>';
                } else {
                  echo '<td><img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail" width="40px"></td>';
                }
                echo '<td>' . $value["perfil"] . '</td>';
                if ($value["estado"] != 0) {
                  echo '<td><button class="btn btn-success btn-xs btnActivar" idUsuario="' . $value["id"] . '" estadoUsuario="0">Activado</button></td>';
                } else {
                  echo '<td><button class="btn btn-danger btn-xs btnActivar" idUsuario="' . $value["id"] . '" estadoUsuario="1">Desactivado</button></td>';
                }
                echo '<td>' . $value["ultimo_login"] . '</td>
                  <td>
                    <div class="btn-group">                   
                      <button class="btn btn-warning btnEditarUsuario" idUsuario="' . $value["id"] . '" data-toggle="modal" data-target="#modalEditarUsuario"><i class="fa fa-pencil"></i></button>
                      <button class="btn btn-danger btnEliminarUsuario" idUsuario="' . $value["id"] . '" fotoUsuario="' . $value["foto"] . '" usuario="' . $value["usuario"] . '"><i class="fa fa-times"></i></button>
                    </div>  
                  </td>
                </tr>';
              }
              ?>

           </table>

         </div>
         <!-- /.agregamos el modal -->
         <div class="modal fade" id="modal-default">
           <div class="modal-dialog">
             <div class="modal-content">
               <form role="form" method="post" enctype="multipart/form-data">
                 <!--=====================================CABEZA DEL MODAL======================================-->
                 <div class="modal-header" style="background:#3c8dbc; color:white">
                   <button type="button" class="close" data-dismiss="modal">&times;</button>
                   <h4 class="modal-title">Agregar usuario</h4>
                 </div>
                 <div class="modal-body">
                   <div class="box-body">
                     <!-- ENTRADA PARA EL NOMBRE -->
                     <div class="form-group">
                       <div class="input-group">
                         <span class="input-group-addon"><i class="fa fa-user"></i></span>
                         <input type="text" class="form-control input-lg" name="nuevoNombre" placeholder="Ingresar nombre" required>
                       </div>
                     </div>
                     <!-- ENTRADA PARA EL USUARIO -->
                     <div class="form-group">
                       <div class="input-group">
                         <span class="input-group-addon"><i class="fa fa-key"></i></span>
                         <input type="text" class="form-control input-lg" name="nuevoUsuario" placeholder="Ingresar usuario" id="nuevoUsuario" required>
                       </div>
                     </div>
                     <!-- ENTRADA PARA LA CONTRASEÑA -->
                     <div class="form-group">
                       <div class="input-group">
                         <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                         <input type="password" class="form-control input-lg" name="nuevoPassword" placeholder="Ingresar contraseña" required>
                       </div>
                     </div>
                     <!-- ENTRADA PARA SELECCIONAR SU PERFIL -->
                     <div class="form-group">
                       <div class="input-group">
                         <span class="input-group-addon"><i class="fa fa-users"></i></span>
                         <select class="form-control input-lg" name="nuevoPerfil">
                           <option value="">Selecionar perfil</option>
                           <option value="Administrador">Administrador</option>
                           <option value="Especial">Especial</option>
                           <option value="Vendedor">Vendedor</option>
                         </select>
                       </div>
                     </div>
                     <!-- ENTRADA PARA SUBIR FOTO -->
                     <div class="form-group">
                       <div class="panel">SUBIR FOTO</div>
                       <input type="file" class="nuevaFoto" name="nuevaFoto">
                       <p class="help-block">Peso máximo de la foto 2MB</p>
                       <img src="vistas/img/usuarios/default/anonymous.png" class="img-thumbnail previsualizar" width="100px">
                     </div>
                   </div>
                 </div>
                 <!--=====================================PIE DEL MODAL ======================================-->
                 <div class="modal-footer">
                   <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                   <button type="submit" class="btn btn-primary">Guardar usuario</button>
                 </div>
                 <?php
                  // instansncia paa el controlador
                  $crearUsuario = new ControladorUsuarios();
                  $crearUsuario->ctrCrearUsuario();
                  ?>
               </form>


             </div>

           </div>
           <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->



       </div>
       <!-- /.box-body -->

     </div>
     <!-- /.box -->

   </section>
   <!-- /.content -->
 </div>