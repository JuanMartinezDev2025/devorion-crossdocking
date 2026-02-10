<div class="container-fluid">
   <div class="card">
      <div class="card-header d-flex justify-content-between">
         <div class="header-title">
            <h4 class="card-title"> <i class="las la-file-archive"></i> Importar Archivo</h4>
         </div>
      </div>
      <div class="card-body">
         <form action="?file_gral" method="POST" enctype="multipart/form-data">
            <div class="row">
               <div class="col-lg-6">
                  <p>Seleccione archivo Excel</p>
                  <input type="file" id="myFile" name="file" required>
               </div>
               <div class="col-lg-6 mt-3">
                   <input type="submit" class="btn btn-primary" name="Guardar" value="Enviar">
               </div>
            </div>
         </form>
      </div>
   </div>
<?php 
if(isset($_POST['Guardar'])){ 
   $dir_subida = 'files/';
   $fichero_subido = $dir_subida . basename($_FILES['file']['name']);
   $nom_file =basename($_FILES['file']['name']);
   move_uploaded_file($_FILES['file']['tmp_name'], $fichero_subido);
   require_once 'assets/vendor/PHPExcel/Classes/PHPExcel.php';
   $archivo = "$fichero_subido";
   $inputFileType = PHPExcel_IOFactory::identify($archivo);
   $objReader = PHPExcel_IOFactory::createReader($inputFileType);
   $objPHPExcel = $objReader->load($archivo);
   $sheet = $objPHPExcel->getSheet(0); 
   $highestRow = $sheet->getHighestRow(); 
   $highestColumn = $sheet->getHighestColumn();
?>
   <div class="card">
      <div class="card-header d-flex justify-content-between">
         <div class="header-title">
            <h4 class="card-title"> <i class="las la-list-alt"></i> Listado de pedidos</h4>
         </div>
      </div>
      <div class="card-body">
         <table class="table table-bordered table-responsive-md table-striped text-center">
            <thead>
               <tr>
                  <th>Guia</th>
                  <th>Codigo</th>
                  <th>Fecha Ent</th>
                  <th>Hora Ent</th>
                  <th>Resultado</th>
               </tr>
            </thead>
            <tbody>
               <?php for ($row = 2; $row <= $highestRow; $row++){ 
                  $a=$sheet->getCell("AB".$row)->getValue();
                  $b=$sheet->getCell("AB".$row)->getValue();
                  $c=$sheet->getCell("F".$row)->getValue();
                  $d=substr($sheet->getCell("D".$row)->getValue(),0,5);
                  
                  $fe =explode("-",$c);
                  $dia = $fe[2]; $mes = $fe[1]; $ano = $fe[0];
                  $jd = GregorianToJD($mes,$dia,$ano);
                  $ped='http://129.146.151.238/bultos/actualiza_entrega.php?guia='.$b.'&fecha='.$jd.'&hora='.$d;
                  $estado=file_get_contents($ped);
                  ?>
               <tr>
                  <td><?php echo $a; ?></td>
                  <td><?php echo $b; ?></td>
                  <td><?php echo $dia.'-'.$mes.'-'.$ano; ?></td>
                  <td><?php echo $d; ?></td>
                  <td><?php echo $estado; ?></td>
               </tr>
            <?php } ?>
            </tbody>
         </table>
      </div>
   </div>
<?php } ?>
</div>