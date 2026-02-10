<link rel="stylesheet" href="./styles/verificador/styles.css">
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 mb-3">
            <div class="d-flex align-items-center justify-content-between welcome-content">
                <div class="navbar-breadcrumb">
                    <h4 class="mb-0"><i class="ri-file-excel-2-line"></i> Verificador de Pedidos</h4>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="card" id="resultado">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title"> <i class="las la-list"></i> Verificador de Archivo</h4>
                    </div>
                </div>

                <div class="card-body">
                    <form id="myForm" action="back-end/leer_documento.php" method="POST" enctype="multipart/form-data">
                        <div class="input-group mb-3" style="width: 100%;" id="bloque_datos">

                            <div class="col-3 text-right pt-1">
                                <label>Archivo</label>
                            </div>
							
							
                            <div class="custom-file">
                                <input type="file" id="archivo" name="archivo">
                            </div>

                        </div>

                        <div class="input-group mb-3" style="width: 100%;" id="bloque_datos">
                            <div class="col-3 text-right pt-1">
                                <label>Bodega</label>
                            </div>

                            <div class="custom-file">
                                <select id="select-bodega" style="width: 60%;">
                                    <option value="">Selecione Opcion..</option>
                                    <option value="P001">CELTA</option>
                                    <option value="P002">LOGINTER</option>
                                    <option value="P003">ALSACIA</option>
                                    <option value="P004">CARTAGENA</option>
                                </select>
                            </div>
                        </div>

                        <div class="input-group mb-3" style="width: 100%;" id="bloque_datos">
                            <div class="col-3 text-right pt-1">
                                <label>Cliente</label>
                            </div>

                            <div class="custom-file">
                                <select id="select-cliente" style="width: 60%;">
                                    <option value="">Selecione Opcion..</option>
                                </select>
                            </div>
                        </div>
						
						
						
                        <div class="text-right" style="width: 70%;">
                            <input type="submit" value="Enviar">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./js/verificador/view.js"></script>
<script src="./js/verificador/lab.js"></script>

<script>
    call_selects('<?php echo $_SESSION['permisos_acceso'];?>', '<?php echo $_SESSION['name_user'];?>');
	
</script>