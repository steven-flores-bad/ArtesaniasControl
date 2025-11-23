<h2 class="text-center"><i class="bi bi-bag"></i>Compra General</h2>
<hr>
<div class="row justify-content-center">
    <div class="col-sm-5">
        <label for="fecha_compra" class="form-label">Fecha de Compra:</label>
        <input type="date" class="form-control" id="fecha_compra" name="fecha_compra" required>
        <input type="hidden" id="id_compra" name="id_compra" value="0">
    </div>
    <div class="col-sm-3">
        <label for="total_compra" class="form-label">Total Compra:</label>
        <input type="number" class="form-control" id="total_compra" name="total_compra" required min="0.01" step="0.01" max="999.99" readonly>
    </div>
</div>
<div class="row justify-content-center mb-3">
<div class="col-sm-8">
        <label for="t_proveedor_id_proveedor" class="form-label">Proveedor:</label>
        <select class="form-select" id="t_proveedor_id_proveedor" name="t_proveedor_id_proveedor" required>
            <option value="">Seleccione un proveedor</option>
        </select>
    </div>
</div>
<div class="row justify-content-center mb-3">
    <div class="col-sm-8">
        <label for="t_empleado_id_empleado" class="form-label">Empleado</label>
        <select class="form-select" id="t_empleado_id_empleado" name="t_empleado_id_empleado" required>
            <option value="">Seleccione un empleado</option>
        </select>
    </div>
</div>
<div class="mt-4 text-center">
    <button type="button" id="btnAgregarProducto" class="btn btn-success"><i class="bi bi-plus-circle"></i> Agregar Producto</button>
    <button type="submit" id="btnGuardar" class="btn btn-dark"><i class="bi bi-floppy-fill"></i> Guardar</button>
    <button type="button" id="btnCancelar" class="btn btn-dark"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
</div>
