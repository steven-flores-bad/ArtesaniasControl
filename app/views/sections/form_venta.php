<h2 class="text-center"><i class="bi bi-cart-check"></i> Venta General </h2>
<hr>
<div class="row justify-content-center">
    <div class="col-sm-5">
        <label for="fecha_venta" class="form-label">Fecha de Venta</label>
        <input type="date" class="form-control" id="fecha_venta" name="fecha_venta" required>
        <input type="hidden" id="id_venta" name="id_venta" value="0">
    </div>
    <div class="col-sm-3">
        <label for="total_venta" class="form-label">Total Venta</label>
        <input type="number" class="form-control" id="total_venta" name="total_venta" required step="0.01" max="999" min="0" readonly>
    </div>
</div>
<div class="row justify-content-center mb-3">
    <div class="col-sm-8">
        <label for="t_cliente_id_cliente" class="form-label">Cliente(opcional)</label>
        <select class="form-select" id="t_cliente_id_cliente" name="t_cliente_id_cliente">
            <option value="">Seleccione un cliente</option>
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
    <button type="button" id="btnAgregarProducto" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Agregar Producto
    </button>
    <button type="submit" id="btnGuardar" class="btn btn-dark">
        <i class="bi bi-floppy-fill"></i> Guardar
    </button>
    <button type="button" id="btnCancelar" class="btn btn-dark">
        <i class="bi bi-x-octagon-fill"></i> Cancelar
    </button>
</div>
