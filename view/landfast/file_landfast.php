<div class="container-fluid">
   <div class="card">
      <div class="card-header d-flex justify-content-between">
         <div class="header-title">
            <h4 class="card-title"> <i class="las la-file-archive"></i> Importar Archivo</h4>
         </div>
      </div>
      <div class="card-body">
         <form action="?file_landfast" method="POST" enctype="multipart/form-data">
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
                  <th>Cliente</th>
                  <th>Direccion</th>
                  <th>Poblacion</th>
                  <th>Fecha Ent</th>
                  <th>Hora Ent</th>
               </tr>
            </thead>
            <tbody>
               <?php for ($row = 2; $row <= $highestRow; $row++){ 
                  $a=$sheet->getCell("B".$row)->getValue();
                  $b=$sheet->getCell("P".$row)->getValue();
                  $c=$sheet->getCell("Q".$row)->getValue();
                  $d=$sheet->getCell("R".$row)->getValue();
                  $e=$sheet->getCell("V".$row)->getValue();
                  $f=$sheet->getCell("BN".$row)->getValue();
                  $str = substr($f,0,10);
                  $fe =explode("/",$str);
                  $dia = $fe[1]; $mes = $fe[0]; $ano = substr($fe[2],0,4);
                  if($dia < 10){$dia='0'.$dia;}
                  if($mes < 10){$mes='0'.$mes;}
                  $fecha = $ano.'-'.$mes.'-'.$dia;
                  $hr = explode(" ",$f);
                  $hora = $hr[1].' '.$hr[2];
                  $hora24 = date("H:i", strtotime($hora));
                  $jd = GregorianToJD($mes,$dia,$ano);
                  $ped='http://129.146.151.238/bultos/actualiza.php?guia='.$a.'&fecha='.$jd.'&hora='.$hora24;
                  $estado=file_get_contents($ped);
                  ?>
               <tr>
                  <td><?php echo $a; ?></td>
                  <td><?php echo $b; ?></td>
                  <td><?php echo $c; ?></td>
                  <td><?php echo $d; ?></td>
                  <td><?php echo $e; ?></td>
                  <td><?php echo $fecha; ?></td>
                  <td><?php echo $hora24; ?></td>
               </tr>
            <?php } ?>
            </tbody>
         </table>
      </div>
   </div>
<?php } ?>
</div>