-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost:3306
-- Tiempo de generación: 27-05-2025 a las 10:46:58
-- Versión del servidor: 8.0.41-0ubuntu0.24.04.1
-- Versión de PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `Artesanias_Adelita`
--

DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertarDetallesCompra`(IN `p_fecha` TIMESTAMP, IN `p_total` DECIMAL(5,2), IN `p_proveedor_id` INT, IN `p_empleado_id` CHAR(4), IN `p_detalles` JSON)
BEGIN
    DECLARE producto_id CHAR(5);
    DECLARE cantidad INT;
    DECLARE precio DECIMAL(5,2);
    DECLARE i INT DEFAULT 0;
    DECLARE total INT;
    DECLARE nuevo_id_compra INT;
    DECLARE mensaje_error VARCHAR(255);

    
    INSERT INTO t_compra (
        fecha_compra,
        total_compra,
        t_proveedor_id_proveedor,
        t_empleado_id_empleado
    ) VALUES (
        p_fecha,
        p_total,
        p_proveedor_id,
        p_empleado_id
    );

    
    SET nuevo_id_compra = LAST_INSERT_ID();

    
    SET total = JSON_LENGTH(p_detalles);

    
    WHILE i < total DO
        SET producto_id = JSON_UNQUOTE(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].t_producto_id_producto')));
        SET cantidad = CAST(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].cantidad_det_compra')) AS UNSIGNED);
        SET precio = CAST(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].precio_det_compra')) AS DECIMAL(5,2));

        
        IF NOT EXISTS (SELECT 1 FROM t_producto WHERE id_producto = producto_id) THEN
            SET mensaje_error = CONCAT('El producto con ID ', producto_id, ' no existe.');
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = mensaje_error;
        END IF;

        
        INSERT INTO t_detalle_compra (
            cantidad_det_compra,
            precio_det_compra,
            t_producto_id_producto,
            t_compra_id_compra
        ) VALUES (
            cantidad,
            precio,
            producto_id,
            nuevo_id_compra
        );

        SET i = i + 1;
    END WHILE;
END$$
DELIMITER ;

DELIMITER $$

CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertarDetallesVenta`(
    IN `p_fecha` DATETIME,
    IN `p_total` DECIMAL(5,2),
    IN `p_cliente_id` INT,
    IN `p_empleado_id` CHAR(4),
    IN `p_detalles` JSON
)
BEGIN
    DECLARE producto_id CHAR(5);
    DECLARE cantidad INT;
    DECLARE precio DECIMAL(6,2);
    DECLARE descuento DECIMAL(6,2);
    DECLARE i INT DEFAULT 0;
    DECLARE total INT;
    DECLARE nuevo_id_venta INT;
    DECLARE mensaje_error VARCHAR(255);

    -- Insertar la venta general
    INSERT INTO t_venta (
        fecha_venta,
        total_venta,
        t_cliente_id_cliente,
        t_empleado_id_empleado
    ) VALUES (
        p_fecha,
        p_total,
        p_cliente_id,
        p_empleado_id
    );

    -- Obtener ID de la nueva venta
    SET nuevo_id_venta = LAST_INSERT_ID();

    -- Número de detalles
    SET total = JSON_LENGTH(p_detalles);

    -- Recorrer y registrar cada detalle
    WHILE i < total DO
        SET producto_id = JSON_UNQUOTE(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].t_producto_id_producto')));
        SET cantidad = CAST(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].cantidad_det_venta')) AS UNSIGNED);
        SET precio = CAST(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].precio_det_venta')) AS DECIMAL(6,2));
        SET descuento = CAST(JSON_EXTRACT(p_detalles, CONCAT('$[', i, '].descuento_aplicado')) AS DECIMAL(6,2));

        -- Validar existencia del producto
        IF NOT EXISTS (SELECT 1 FROM t_producto WHERE id_producto = producto_id) THEN
            SET mensaje_error = CONCAT('El producto con ID ', producto_id, ' no existe.');
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = mensaje_error;
        END IF;

        -- Insertar detalle
        INSERT INTO t_detalle_venta (
            cantidad_det_venta,
            precio_det_venta,
            descuento_aplicado,
            t_producto_id_producto,
            t_venta_id_venta
        ) VALUES (
            cantidad,
            precio,
            descuento,
            producto_id,
            nuevo_id_venta
        );

        SET i = i + 1;
    END WHILE;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `log_operaciones`
--

CREATE TABLE `log_operaciones` (
  `id_log` int NOT NULL,
  `tabla_afectada` varchar(50) NOT NULL,
  `id_registro_afectado` varchar(50) DEFAULT NULL,
  `tipo_operacion` enum('Inserto','Actualizo','Elimino') NOT NULL,
  `datos_anteriores` json DEFAULT NULL,
  `datos_nuevos` json DEFAULT NULL,
  `fecha_operacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `usuario` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_cargo_empleado`
--

CREATE TABLE `t_cargo_empleado` (
  `id_cargo_empleado` char(5) NOT NULL,
  `nombre_cargo_empleado` varchar(45) NOT NULL,
  `descripcion_cargo_empleado` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `t_cargo_empleado`
--

INSERT INTO `t_cargo_empleado` (`id_cargo_empleado`, `nombre_cargo_empleado`, `descripcion_cargo_empleado`) VALUES
('C001', 'Gerente', 'Encargado de supervisar todo el negocio'),
('C002', 'Vendedor', 'Atiende a los clientes y realiza ventas'),
('C003', 'Artesano', 'Elabora los productos artesanales'),
('C004', 'Bodeguero', 'Encargado del almacenamiento de productos'),
('C005', 'Cajero', 'Encargado de caja'),
('CEMP1', 'Vendedor', 'Vendedor del local'),
('CEMP2', 'Administrador ', 'Administrador de usuarios');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_cliente`
--

CREATE TABLE `t_cliente` (
  `id_cliente` int NOT NULL,
  `dui_cliente` char(10) DEFAULT NULL,
  `nombre_cliente` varchar(30) NOT NULL,
  `telefono_cliente` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_cliente`
--
DELIMITER $$
CREATE TRIGGER `tr_log_delete_cliente` BEFORE DELETE ON `t_cliente` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_cliente',
    OLD.id_cliente,
    'Elimino',
    JSON_OBJECT(
      'ID de cliente', OLD.id_cliente,
      'DUI de cliente', OLD.dui_cliente,
      'Nombre de cliente', OLD.nombre_cliente,
      'Telefono de cliente',OLD.telefono_cliente
    ),
    @usuario
  );
  END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_insert_cliente` AFTER INSERT ON `t_cliente` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_nuevos,
    usuario
  ) VALUES (
    't_cliente',
    NEW.id_cliente,
    'Inserto',
    JSON_OBJECT(
      'ID de cliente', NEW.id_cliente,
      'DUI de cliente', NEW.dui_cliente,
      'Nombre de cliente', NEW.nombre_cliente,
      'Telefono de cliente', NEW.telefono_cliente
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_cliente` BEFORE UPDATE ON `t_cliente` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_cliente',
    OLD.id_cliente,
    'Actualizo',
    JSON_OBJECT(
      'ID de cliente', OLD.id_cliente,
      'DUI de cliente', OLD.dui_cliente,
      'Nombre de cliente', OLD.nombre_cliente,
      'Telefono de cliente',OLD.telefono_cliente
    ),
    JSON_OBJECT(
      'ID de cliente', NEW.id_cliente,
      'DUI de cliente', NEW.dui_cliente,
      'Nombre de cliente', NEW.nombre_cliente,
      'Telefono de cliente',NEW.telefono_cliente
    ),
    @usuario
  );END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_compra`
--

CREATE TABLE `t_compra` (
  `id_compra` int NOT NULL,
  `fecha_compra` timestamp NOT NULL,
  `total_compra` decimal(5,2) NOT NULL,
  `t_proveedor_id_proveedor` int NOT NULL,
  `t_empleado_id_empleado` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_compra`
--
DELIMITER $$
CREATE TRIGGER `tr_log_delete_t_compra` BEFORE DELETE ON `t_compra` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_compra',
    OLD.id_compra,
    'Elimino',
    JSON_OBJECT(
      'ID de compra', OLD.id_compra,
      'Fecha de compra', OLD.fecha_compra,
      'Total de compra', OLD.total_compra,
      'ID proveedor', OLD.t_proveedor_id_proveedor,
      'ID empleado', OLD.t_empleado_id_empleado
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_t_compra` BEFORE UPDATE ON `t_compra` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_compra',
    OLD.id_compra,
    'Actualizo',
    JSON_OBJECT(
      'ID de compra', OLD.id_compra,
      'Fecha de compra', OLD.fecha_compra,
      'Total de compra', OLD.total_compra,
      'ID proveedor', OLD.t_proveedor_id_proveedor,
      'ID empleado', OLD.t_empleado_id_empleado
    ),
    JSON_OBJECT(
      'ID de compra', NEW.id_compra,
      'Fecha de compra', NEW.fecha_compra,
      'Total de compra', NEW.total_compra,
      'ID proveedor', NEW.t_proveedor_id_proveedor,
      'ID empleado', NEW.t_empleado_id_empleado
    ),
    @usuario
  );END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_detalle_compra`
--

CREATE TABLE `t_detalle_compra` (
  `cod_det_compra` int NOT NULL,
  `cantidad_det_compra` char(10) NOT NULL,
  `precio_det_compra` decimal(5,2) NOT NULL,
  `t_producto_id_producto` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `t_compra_id_compra` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_detalle_compra`
--
DELIMITER $$
CREATE TRIGGER `actualizar_existencia_compra` AFTER INSERT ON `t_detalle_compra` FOR EACH ROW BEGIN 
UPDATE t_producto 
SET existencia_producto = existencia_producto + NEW.cantidad_det_compra 
WHERE id_producto = NEW.t_producto_id_producto;
END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_delete_t_detalle_compra` BEFORE DELETE ON `t_detalle_compra` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_detalle_compra',
    OLD.cod_det_compra,
    'Elimino',
    JSON_OBJECT(
      'Código detalle compra', OLD.cod_det_compra,
      'Cantidad', OLD.cantidad_det_compra,
      'Precio', OLD.precio_det_compra,
      'ID producto', OLD.t_producto_id_producto,
      'ID compra', OLD.t_compra_id_compra
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_insert_t_detalle_compra` AFTER INSERT ON `t_detalle_compra` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_nuevos,
    usuario
  ) VALUES (
    't_detalle_compra',
    NEW.cod_det_compra,
    'Inserto',
    JSON_OBJECT(
      'Código detalle compra', NEW.cod_det_compra,
      'Cantidad', NEW.cantidad_det_compra,
      'Precio', NEW.precio_det_compra,
      'ID producto', NEW.t_producto_id_producto,
      'ID compra', NEW.t_compra_id_compra
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_t_detalle_compra` BEFORE UPDATE ON `t_detalle_compra` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_detalle_compra',
    OLD.cod_det_compra,
    'Actualizo',
    JSON_OBJECT(
      'Código detalle compra', OLD.cod_det_compra,
      'Cantidad', OLD.cantidad_det_compra,
      'Precio', OLD.precio_det_compra,
      'ID producto', OLD.t_producto_id_producto,
      'ID compra', OLD.t_compra_id_compra
    ),
    JSON_OBJECT(
      'Código detalle compra', NEW.cod_det_compra,
      'Cantidad', NEW.cantidad_det_compra,
      'Precio', NEW.precio_det_compra,
      'ID producto', NEW.t_producto_id_producto,
      'ID compra', NEW.t_compra_id_compra
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_manejo_total_existencia_producto` AFTER UPDATE ON `t_detalle_compra`
 FOR EACH ROW BEGIN
    DECLARE cantidad_old INT;
    DECLARE cantidad_new INT;
    DECLARE diferencia_cantidad INT;
    DECLARE total_old DECIMAL(10,2);
    DECLARE total_new DECIMAL(10,2);
    DECLARE ajuste_total DECIMAL(10,2);
    DECLARE nueva_existencia INT;

    SET cantidad_old = CAST(OLD.cantidad_det_compra AS SIGNED);
    SET cantidad_new = CAST(NEW.cantidad_det_compra AS SIGNED);
    SET diferencia_cantidad = cantidad_new - cantidad_old;

    -- 1. Si cambió el producto
    IF OLD.t_producto_id_producto <> NEW.t_producto_id_producto THEN
        -- Restar al producto anterior
        UPDATE t_producto
        SET existencia_producto = existencia_producto - cantidad_old
        WHERE id_producto = OLD.t_producto_id_producto;

        -- Sumar al producto nuevo
        UPDATE t_producto
        SET existencia_producto = existencia_producto + cantidad_new
        WHERE id_producto = NEW.t_producto_id_producto;
    ELSE
        -- 2. Si solo cambió la cantidad (producto igual)
        IF cantidad_old <> cantidad_new THEN
            SET nueva_existencia = (
                SELECT existencia_producto + diferencia_cantidad
                FROM t_producto
                WHERE id_producto = NEW.t_producto_id_producto
            );

            IF nueva_existencia >= 0 THEN
                UPDATE t_producto
                SET existencia_producto = existencia_producto + diferencia_cantidad
                WHERE id_producto = NEW.t_producto_id_producto;
            END IF;
        END IF;
    END IF;

    -- 3. Si cambió la cantidad o el precio, ajustar total correctamente
    IF OLD.precio_det_compra <> NEW.precio_det_compra OR cantidad_old <> cantidad_new THEN
        SET total_old = cantidad_old * OLD.precio_det_compra;
        SET total_new = cantidad_new * NEW.precio_det_compra;
        SET ajuste_total = total_new - total_old;

        UPDATE t_compra
        SET total_compra = total_compra + ajuste_total
        WHERE id_compra = NEW.t_compra_id_compra;
    END IF;
    END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_revertir_detalle_compra` AFTER DELETE ON `t_detalle_compra`
 FOR EACH ROW BEGIN
    DECLARE cantidad INT;
    DECLARE precio DECIMAL(6,2);
    DECLARE total_detalle DECIMAL(10,2);

    -- Convertir valores
    SET cantidad = CAST(OLD.cantidad_det_compra AS SIGNED);
    SET precio = OLD.precio_det_compra;

    -- 1. Restar existencia del producto (como si nunca se hubiera comprado)
    UPDATE t_producto
    SET existencia_producto = existencia_producto - cantidad
    WHERE id_producto = OLD.t_producto_id_producto;

    -- 2. Calcular total del detalle eliminado
    SET total_detalle = cantidad * precio;

    -- 3. Restar ese total del total_compra
    UPDATE t_compra
    SET total_compra = total_compra - total_detalle
    WHERE id_compra = OLD.t_compra_id_compra;
    END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_detalle_venta`
--

CREATE TABLE `t_detalle_venta` (
  `cod_det_venta` int NOT NULL,
  `cantidad_det_venta` char(6) NOT NULL,
  `precio_det_venta` decimal(6,2) NOT NULL,
  `descuento_aplicado` decimal(6,2) DEFAULT NULL,
  `t_producto_id_producto` char(5) NOT NULL,
  `t_venta_id_venta` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_detalle_venta`
--
DELIMITER $$
CREATE TRIGGER `actualizar_existencia_venta` AFTER INSERT ON `t_detalle_venta` FOR EACH ROW BEGIN 
UPDATE t_producto 
SET existencia_producto = existencia_producto - NEW.cantidad_det_venta 
WHERE id_producto = NEW.t_producto_id_producto;
END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_delete_detalle_venta` BEFORE DELETE ON `t_detalle_venta` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_detalle_venta',
    OLD.cod_det_venta,
    'Elimino',
    JSON_OBJECT(
      'Código', OLD.cod_det_venta,
      'Cantidad', OLD.cantidad_det_venta,
      'Precio', OLD.precio_det_venta,
      'Descuento aplicado', OLD.descuento_aplicado,
      'ID producto', OLD.t_producto_id_producto,
      'ID venta', OLD.t_venta_id_venta
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_insert_detalle_venta` AFTER INSERT ON `t_detalle_venta` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_nuevos,
    usuario
  ) VALUES (
    't_detalle_venta',
    NEW.cod_det_venta,
    'Inserto',
    JSON_OBJECT(
      'Código', NEW.cod_det_venta,
      'Cantidad', NEW.cantidad_det_venta,
      'Precio', NEW.precio_det_venta,
      'Descuento aplicado', NEW.descuento_aplicado,
      'ID producto', NEW.t_producto_id_producto,
      'ID venta', NEW.t_venta_id_venta
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_detalle_venta` BEFORE UPDATE ON `t_detalle_venta` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_detalle_venta',
    OLD.cod_det_venta,
    'Actualizo',
    JSON_OBJECT(
      'Código', OLD.cod_det_venta,
      'Cantidad', OLD.cantidad_det_venta,
      'Precio', OLD.precio_det_venta,
      'Descuento aplicado', OLD.descuento_aplicado,
      'ID producto', OLD.t_producto_id_producto,
      'ID venta', OLD.t_venta_id_venta
    ),
    JSON_OBJECT(
      'Código', NEW.cod_det_venta,
      'Cantidad', NEW.cantidad_det_venta,
      'Precio', NEW.precio_det_venta,
      'Descuento aplicado', NEW.descuento_aplicado,
      'ID producto', NEW.t_producto_id_producto,
      'ID venta', NEW.t_venta_id_venta
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_manejo_total_existencia_venta` AFTER UPDATE ON `t_detalle_venta`
 FOR EACH ROW BEGIN
    DECLARE cantidad_old INT;
    DECLARE cantidad_new INT;
    DECLARE diferencia_cantidad INT;
    DECLARE descuento_old DECIMAL(6,2);
    DECLARE descuento_new DECIMAL(6,2);
    DECLARE total_old DECIMAL(10,2);
    DECLARE total_new DECIMAL(10,2);
    DECLARE ajuste_total DECIMAL(10,2);
    DECLARE nueva_existencia INT;

    -- Conversión segura
    SET cantidad_old = CAST(OLD.cantidad_det_venta AS SIGNED);
    SET cantidad_new = CAST(NEW.cantidad_det_venta AS SIGNED);
    SET diferencia_cantidad = cantidad_new - cantidad_old;

    -- Descuentos como porcentaje
    SET descuento_old = IFNULL(OLD.descuento_aplicado, 0);
    SET descuento_new = IFNULL(NEW.descuento_aplicado, 0);

    -- 1. Manejo de existencia
    IF OLD.t_producto_id_producto <> NEW.t_producto_id_producto THEN
        UPDATE t_producto
        SET existencia_producto = existencia_producto + cantidad_old
        WHERE id_producto = OLD.t_producto_id_producto;

        UPDATE t_producto
        SET existencia_producto = existencia_producto - cantidad_new
        WHERE id_producto = NEW.t_producto_id_producto;
    ELSE
        IF cantidad_old <> cantidad_new THEN
            SET nueva_existencia = (
                SELECT existencia_producto - diferencia_cantidad
                FROM t_producto
                WHERE id_producto = NEW.t_producto_id_producto
            );

            IF nueva_existencia >= 0 THEN
                UPDATE t_producto
                SET existencia_producto = existencia_producto - diferencia_cantidad
                WHERE id_producto = NEW.t_producto_id_producto;
            END IF;
        END IF;
    END IF;

    -- 2. Recalcular total considerando descuento como porcentaje
    SET total_old = cantidad_old * (OLD.precio_det_venta * (1 - (descuento_old / 100)));
    SET total_new = cantidad_new * (NEW.precio_det_venta * (1 - (descuento_new / 100)));
    SET ajuste_total = total_new - total_old;

    IF ajuste_total <> 0 THEN
        UPDATE t_venta
        SET total_venta = total_venta + ajuste_total
        WHERE id_venta = NEW.t_venta_id_venta;
    END IF;
    END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_revertir_detalle_venta` AFTER DELETE ON `t_detalle_venta`
 FOR EACH ROW BEGIN
    DECLARE cantidad INT;
    DECLARE precio DECIMAL(6,2);
    DECLARE descuento DECIMAL(6,2);
    DECLARE total_detalle DECIMAL(10,2);

    -- Convertir valores
    SET cantidad = CAST(OLD.cantidad_det_venta AS SIGNED);
    SET precio = OLD.precio_det_venta;
    SET descuento = IFNULL(OLD.descuento_aplicado, 0);

    -- 1. Devolver existencia al producto
    UPDATE t_producto
    SET existencia_producto = existencia_producto + cantidad
    WHERE id_producto = OLD.t_producto_id_producto;

    -- 2. Calcular total del detalle eliminado considerando el descuento como porcentaje
    SET total_detalle = cantidad * (precio * (1 - (descuento / 100)));

    -- 3. Restar ese total del total_venta
    UPDATE t_venta
    SET total_venta = total_venta - total_detalle
    WHERE id_venta = OLD.t_venta_id_venta;
    END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_empleado`
--

CREATE TABLE `t_empleado` (
  `id_empleado` char(4) NOT NULL,
  `nombre_empleado` varchar(50) NOT NULL,
  `dui_empleado` char(10) NOT NULL,
  `fnacimiento_empleado` date NOT NULL,
  `direccion_empleado` varchar(100) DEFAULT NULL,
  `telmovil_empleado` char(10) NOT NULL,
  `correo_empleado` varchar(90) NOT NULL,
  `t_cargo_empleado_id_cargo_empleado` char(5) NOT NULL,
  `estado_empleado` enum('activo','desactivado') DEFAULT 'activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `t_empleado`
--

INSERT INTO `t_empleado` (`id_empleado`, `nombre_empleado`, `dui_empleado`, `fnacimiento_empleado`, `direccion_empleado`, `telmovil_empleado`, `correo_empleado`, `t_cargo_empleado_id_cargo_empleado`, `estado_empleado`) VALUES
('E001', 'Ana López', '12345678-9', '1990-01-15', 'Calle Luna #12', '70112233', 'ana@example.com', 'C001', 'activo'),
('E002', 'Carlos Ruiz', '23456789-0', '1985-06-23', 'Av. Central 34', '71223344', 'carlos@example.com', 'C002', 'activo'),
('E003', 'Marta Gómez', '34567890-1', '1992-11-30', 'Col. San Pedro', '72334455', 'marta@example.com', 'C003', 'activo'),
('E004', 'Luis Pérez', '45678901-2', '1988-04-05', 'Barrio El Centro', '73445566', 'luis@example.com', 'C004', 'desactivado'),
('E005', 'Laura Torres', '56789012-3', '1995-09-18', 'Calle El Sol 8', '74556677', 'laura@example.com', 'C005', 'activo'),
('E006', 'Jorge Díaz', '67890123-4', '1991-02-14', 'Zona Industrial', '75667788', 'jorge@example.com', 'C004', 'activo'),
('EM01', 'Lilian Yolanda Ramos', '99999999-0', '2024-11-15', 'Santa Ana', '2323-4343', 'pruebasdesarrollo1@gmail.com', 'CEMP2', 'activo'),
('EM02', 'Juan Lopez', '23232321-0', '2024-12-02', 'Santa Ana', '2323-0909', 'pruebalocal2@gmail.com', 'CEMP1', 'activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_permisos_temporales`
--

CREATE TABLE `t_permisos_temporales` (
  `id_permiso` int NOT NULL,
  `id_usuario` int NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `id_registro` varchar(30) DEFAULT NULL,
  `accion` varchar(10) NOT NULL,
  `fecha_solicitud` datetime DEFAULT NULL,
  `fecha_expiracion` datetime DEFAULT NULL,
  `estado` enum('pendiente','aceptado','rechazado') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_producto`
--

CREATE TABLE `t_producto` (
  `id_producto` char(5) NOT NULL,
  `nombre_producto` varchar(45) NOT NULL,
  `material_producto` varchar(30) DEFAULT NULL,
  `proceso_de_fabricacion` tinyint(1) DEFAULT NULL,
  `existencia_producto` int NOT NULL,
  `t_tipolinproducto_cod_tipolinproducto` char(4) NOT NULL,
  `t_proveedor_id_proveedor` int NOT NULL,
  `foto_producto` varchar(200) DEFAULT NULL,
  `foto_producto_trasera` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_producto`
--
DELIMITER $$
CREATE TRIGGER `insertar_t_producto` BEFORE INSERT ON `t_producto`
 FOR EACH ROW BEGIN
    DECLARE nuevo_id CHAR(5);
    DECLARE ultimo_id INT;

    
    SET ultimo_id = (SELECT IFNULL(MAX(CAST(id_producto AS UNSIGNED)), 0) FROM t_producto);

    
    SET nuevo_id = LPAD(ultimo_id + 1, 5, '0');

    
    SET NEW.id_producto = nuevo_id;
    END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_delete_t_producto` BEFORE DELETE ON `t_producto` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_producto',
    OLD.id_producto,
    'Elimino',
    JSON_OBJECT(
      'ID de producto', OLD.id_producto,
      'Nombre del producto', OLD.nombre_producto,
      'Material', OLD.material_producto,
      'Proceso de fabricación', OLD.proceso_de_fabricacion,
      'Existencia', OLD.existencia_producto,
      'ID línea', OLD.t_tipolinproducto_cod_tipolinproducto,
      'ID proveedor', OLD.t_proveedor_id_proveedor
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_insert_t_producto` AFTER INSERT ON `t_producto` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_nuevos,
    usuario
  ) VALUES (
    't_producto',
    NEW.id_producto,
    'Inserto',
    JSON_OBJECT(
      'ID de producto', NEW.id_producto,
      'Nombre del producto', NEW.nombre_producto,
      'Material', NEW.material_producto,
      'Proceso de fabricación', NEW.proceso_de_fabricacion,
      'Existencia', NEW.existencia_producto,
      'ID línea', NEW.t_tipolinproducto_cod_tipolinproducto,
      'ID proveedor', NEW.t_proveedor_id_proveedor
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_t_producto` BEFORE UPDATE ON `t_producto` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_producto',
    OLD.id_producto,
    'Actualizo',
    JSON_OBJECT(
      'ID de producto', OLD.id_producto,
      'Nombre del producto', OLD.nombre_producto,
      'Material', OLD.material_producto,
      'Proceso de fabricación', OLD.proceso_de_fabricacion,
      'Existencia', OLD.existencia_producto,
      'ID línea', OLD.t_tipolinproducto_cod_tipolinproducto,
      'ID proveedor', OLD.t_proveedor_id_proveedor
    ),
    JSON_OBJECT(
      'ID de producto', NEW.id_producto,
      'Nombre del producto', NEW.nombre_producto,
      'Material', NEW.material_producto,
      'Proceso de fabricación', NEW.proceso_de_fabricacion,
      'Existencia', NEW.existencia_producto,
      'ID línea', NEW.t_tipolinproducto_cod_tipolinproducto,
      'ID proveedor', NEW.t_proveedor_id_proveedor
    ),
    @usuario
  );END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_proveedor`
--

CREATE TABLE `t_proveedor` (
  `id_proveedor` int NOT NULL,
  `identificador_unico` varchar(18) NOT NULL,
  `nombre_proveedor` varchar(50) NOT NULL,
  `direccion_proveedor` varchar(100) DEFAULT NULL,
  `telefono_proveedor` char(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_proveedor`
--
DELIMITER $$
CREATE TRIGGER `insertar_t_proveedor` BEFORE INSERT ON `t_proveedor`
 FOR EACH ROW BEGIN
    DECLARE nuevo_id VARCHAR(16);
    DECLARE nombre_iniciales CHAR(2);
    DECLARE direccion_iniciales CHAR(2);
    DECLARE telefono_partes CHAR(4);
    DECLARE num_secuencial CHAR(2);
    
    SET nombre_iniciales = UPPER(CONCAT(
        SUBSTRING(NEW.nombre_proveedor, 1, 1), 
        SUBSTRING(NEW.nombre_proveedor, CHAR_LENGTH(NEW.nombre_proveedor), 1)));
    
    SET direccion_iniciales = UPPER(CONCAT(
        SUBSTRING(NEW.direccion_proveedor, 1, 1), 
        SUBSTRING(NEW.direccion_proveedor, CHAR_LENGTH(NEW.direccion_proveedor), 1)));
    
    SET telefono_partes = SUBSTRING(NEW.telefono_proveedor, -4);
    
    SET num_secuencial = LPAD((SELECT COUNT(*) + 1 FROM t_proveedor), 2, '0');
    
    SET nuevo_id = CONCAT(nombre_iniciales, direccion_iniciales, telefono_partes, '-', num_secuencial);
    
    SET NEW.identificador_unico = nuevo_id;
    END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_delete_t_proveedor` BEFORE DELETE ON `t_proveedor` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_proveedor',
    OLD.id_proveedor,
    'Elimino',
    JSON_OBJECT(
      'ID de proveedor', OLD.id_proveedor,
      'Identificador único', OLD.identificador_unico,
      'Nombre de proveedor', OLD.nombre_proveedor,
      'Dirección de proveedor', OLD.direccion_proveedor,
      'Teléfono de proveedor', OLD.telefono_proveedor
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_insert_t_proveedor` AFTER INSERT ON `t_proveedor` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_nuevos,
    usuario
  ) VALUES (
    't_proveedor',
    NEW.id_proveedor,
    'Inserto',
    JSON_OBJECT(
      'ID de proveedor', NEW.id_proveedor,
      'Identificador único', NEW.identificador_unico,
      'Nombre de proveedor', NEW.nombre_proveedor,
      'Dirección de proveedor', NEW.direccion_proveedor,
      'Teléfono de proveedor', NEW.telefono_proveedor
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_t_proveedor` BEFORE UPDATE ON `t_proveedor` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_proveedor',
    OLD.id_proveedor,
    'Actualizo',
    JSON_OBJECT(
      'ID de proveedor', OLD.id_proveedor,
      'Identificador único', OLD.identificador_unico,
      'Nombre de proveedor', OLD.nombre_proveedor,
      'Dirección de proveedor', OLD.direccion_proveedor,
      'Teléfono de proveedor', OLD.telefono_proveedor
    ),
    JSON_OBJECT(
      'ID de proveedor', NEW.id_proveedor,
      'Identificador único', NEW.identificador_unico,
      'Nombre de proveedor', NEW.nombre_proveedor,
      'Dirección de proveedor', NEW.direccion_proveedor,
      'Teléfono de proveedor', NEW.telefono_proveedor
    ),
    @usuario
  );END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_tipolinproducto`
--

CREATE TABLE `t_tipolinproducto` (
  `cod_tipolinproducto` char(4) NOT NULL,
  `nombre_linproducto` varchar(35) NOT NULL,
  `descripcion_linproducto` varchar(55) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_tipolinproducto`
--
DELIMITER $$
CREATE TRIGGER `insertar_t_tipolinproducto` BEFORE INSERT ON `t_tipolinproducto`
 FOR EACH ROW BEGIN 
    DECLARE nuevo_codigo CHAR(4); 
    DECLARE num_secuencial INT;

    
    SET num_secuencial = 1;

    
    REPEAT
        SET nuevo_codigo = CONCAT('TP', LPAD(num_secuencial, 2, '0'));
        SET num_secuencial = num_secuencial + 1;
    UNTIL NOT EXISTS (
        SELECT 1 
        FROM t_tipolinproducto 
        WHERE cod_tipolinproducto = nuevo_codigo
    )
    END REPEAT;

    
    SET NEW.cod_tipolinproducto = nuevo_codigo;
    END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_delete_t_tipolinproducto` BEFORE DELETE ON `t_tipolinproducto` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_tipolinproducto',
    OLD.cod_tipolinproducto,
    'Elimino',
    JSON_OBJECT(
      'Código de línea', OLD.cod_tipolinproducto,
      'Nombre de línea', OLD.nombre_linproducto,
      'Descripción de línea', OLD.descripcion_linproducto
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_insert_t_tipolinproducto` AFTER INSERT ON `t_tipolinproducto` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_nuevos,
    usuario
  ) VALUES (
    't_tipolinproducto',
    NEW.cod_tipolinproducto,
    'Inserto',
    JSON_OBJECT(
      'Código de línea', NEW.cod_tipolinproducto,
      'Nombre de línea', NEW.nombre_linproducto,
      'Descripción de línea', NEW.descripcion_linproducto
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_t_tipolinproducto` BEFORE UPDATE ON `t_tipolinproducto` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_tipolinproducto',
    OLD.cod_tipolinproducto,
    'Actualizo',
    JSON_OBJECT(
      'Código de línea', OLD.cod_tipolinproducto,
      'Nombre de línea', OLD.nombre_linproducto,
      'Descripción de línea', OLD.descripcion_linproducto
    ),
    JSON_OBJECT(
      'Código de línea', NEW.cod_tipolinproducto,
      'Nombre de línea', NEW.nombre_linproducto,
      'Descripción de línea', NEW.descripcion_linproducto
    ),
    @usuario
  );END$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_tipousuario`
--

CREATE TABLE `t_tipousuario` (
  `id_tipousuario` int NOT NULL,
  `nombre_tipousuario` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `t_tipousuario`
--

INSERT INTO `t_tipousuario` (`id_tipousuario`, `nombre_tipousuario`) VALUES
(1, 'Administrador'),
(4, 'Vendedor'),
(6, 'Empleado'),
(7, 'Supervisor'),
(8, 'Cajero'),
(9, 'Contador'),
(10, 'Soporte Técnico'),
(11, 'Gerente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_usuario`
--

CREATE TABLE `t_usuario` (
  `id_usuario` int NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `contraseña_usuario` varchar(255) NOT NULL,
  `fechacreacion_usuario` date NOT NULL,
  `t_tipousuario_id_tipousuario` int NOT NULL,
  `t_empleado_id_empleado` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `t_usuario`
--

INSERT INTO `t_usuario` (`id_usuario`, `nombre_usuario`, `contraseña_usuario`, `fechacreacion_usuario`, `t_tipousuario_id_tipousuario`, `t_empleado_id_empleado`) VALUES
(1, 'Lilian Yolanda', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2024-11-15', 1, 'EM01'),
(10, 'Juan Lopez', '7c4a8d09ca3762af61e59520943dc26494f8941b', '2024-12-02', 4, 'EM02'),
(12, 'Ana Garcia', '123456', '2025-05-01', 1, 'E001'),
(13, 'Carlos Rivera', '123456', '2025-05-10', 4, 'E002'),
(14, 'Marta Giron', '123456', '2025-05-10', 6, 'E003'),
(15, 'Luis Perez', '123456', '2025-05-11', 10, 'E004'),
(16, 'Mario Torres', '123456', '2025-05-09', 9, 'E005'),
(17, 'Mauricio Diaz', '123456', '2025-05-05', 11, 'E006');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_venta`
--

CREATE TABLE `t_venta` (
  `id_venta` int NOT NULL,
  `fecha_venta` datetime NOT NULL,
  `total_venta` decimal(5,2) NOT NULL,
  `t_cliente_id_cliente` int DEFAULT NULL,
  `t_empleado_id_empleado` char(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Disparadores `t_venta`
--
DELIMITER $$
CREATE TRIGGER `tr_log_delete_t_venta` BEFORE DELETE ON `t_venta` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    usuario
  ) VALUES (
    't_venta',
    OLD.id_venta,
    'Elimino',
    JSON_OBJECT(
      'ID de venta', OLD.id_venta,
      'Fecha de venta', OLD.fecha_venta,
      'Total de venta', OLD.total_venta,
      'ID cliente', OLD.t_cliente_id_cliente,
      'ID empleado', OLD.t_empleado_id_empleado
    ),
    @usuario
  );END$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_log_update_t_venta` BEFORE UPDATE ON `t_venta` FOR EACH ROW BEGIN
  INSERT INTO log_operaciones (
    tabla_afectada,
    id_registro_afectado,
    tipo_operacion,
    datos_anteriores,
    datos_nuevos,
    usuario
  ) VALUES (
    't_venta',
    OLD.id_venta,
    'Actualizo',
    JSON_OBJECT(
      'ID de venta', OLD.id_venta,
      'Fecha de venta', OLD.fecha_venta,
      'Total de venta', OLD.total_venta,
      'ID cliente', OLD.t_cliente_id_cliente,
      'ID empleado', OLD.t_empleado_id_empleado
    ),
    JSON_OBJECT(
      'ID de venta', NEW.id_venta,
      'Fecha de venta', NEW.fecha_venta,
      'Total de venta', NEW.total_venta,
      'ID cliente', NEW.t_cliente_id_cliente,
      'ID empleado', NEW.t_empleado_id_empleado
    ),
    @usuario
  );END$$
DELIMITER ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `log_operaciones`
--
ALTER TABLE `log_operaciones`
  ADD PRIMARY KEY (`id_log`);

--
-- Indices de la tabla `t_cargo_empleado`
--
ALTER TABLE `t_cargo_empleado`
  ADD PRIMARY KEY (`id_cargo_empleado`);

--
-- Indices de la tabla `t_cliente`
--
ALTER TABLE `t_cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `t_compra`
--
ALTER TABLE `t_compra`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_proveedor_compra` (`t_proveedor_id_proveedor`),
  ADD KEY `fk_empleado_compra` (`t_empleado_id_empleado`);

--
-- Indices de la tabla `t_detalle_compra`
--
ALTER TABLE `t_detalle_compra`
  ADD PRIMARY KEY (`cod_det_compra`),
  ADD KEY `fk_producto` (`t_producto_id_producto`),
  ADD KEY `fk_compra` (`t_compra_id_compra`);

--
-- Indices de la tabla `t_detalle_venta`
--
ALTER TABLE `t_detalle_venta`
  ADD PRIMARY KEY (`cod_det_venta`),
  ADD KEY `fk_producto_venta` (`t_producto_id_producto`),
  ADD KEY `fk_venta` (`t_venta_id_venta`);

--
-- Indices de la tabla `t_empleado`
--
ALTER TABLE `t_empleado`
  ADD PRIMARY KEY (`id_empleado`),
  ADD KEY `fk_cargo_empleado` (`t_cargo_empleado_id_cargo_empleado`);

--
-- Indices de la tabla `t_permisos_temporales`
--
ALTER TABLE `t_permisos_temporales`
  ADD PRIMARY KEY (`id_permiso`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `t_producto`
--
ALTER TABLE `t_producto`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `fk_tipolinproducto` (`t_tipolinproducto_cod_tipolinproducto`),
  ADD KEY `fk_proveedor` (`t_proveedor_id_proveedor`);

--
-- Indices de la tabla `t_proveedor`
--
ALTER TABLE `t_proveedor`
  ADD PRIMARY KEY (`id_proveedor`),
  ADD UNIQUE KEY `identificador_unico` (`identificador_unico`);

--
-- Indices de la tabla `t_tipolinproducto`
--
ALTER TABLE `t_tipolinproducto`
  ADD PRIMARY KEY (`cod_tipolinproducto`);

--
-- Indices de la tabla `t_tipousuario`
--
ALTER TABLE `t_tipousuario`
  ADD PRIMARY KEY (`id_tipousuario`);

--
-- Indices de la tabla `t_usuario`
--
ALTER TABLE `t_usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `fk_tipousuario` (`t_tipousuario_id_tipousuario`),
  ADD KEY `fk_empleado_usuario` (`t_empleado_id_empleado`);

--
-- Indices de la tabla `t_venta`
--
ALTER TABLE `t_venta`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_cliente_venta` (`t_cliente_id_cliente`),
  ADD KEY `fk_empleado_venta` (`t_empleado_id_empleado`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `log_operaciones`
--
ALTER TABLE `log_operaciones`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT de la tabla `t_cliente`
--
ALTER TABLE `t_cliente`
  MODIFY `id_cliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=233;

--
-- AUTO_INCREMENT de la tabla `t_compra`
--
ALTER TABLE `t_compra`
  MODIFY `id_compra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=158;

--
-- AUTO_INCREMENT de la tabla `t_detalle_compra`
--
ALTER TABLE `t_detalle_compra`
  MODIFY `cod_det_compra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=679;

--
-- AUTO_INCREMENT de la tabla `t_detalle_venta`
--
ALTER TABLE `t_detalle_venta`
  MODIFY `cod_det_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=570;

--
-- AUTO_INCREMENT de la tabla `t_permisos_temporales`
--
ALTER TABLE `t_permisos_temporales`
  MODIFY `id_permiso` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `t_proveedor`
--
ALTER TABLE `t_proveedor`
  MODIFY `id_proveedor` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT de la tabla `t_tipousuario`
--
ALTER TABLE `t_tipousuario`
  MODIFY `id_tipousuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `t_usuario`
--
ALTER TABLE `t_usuario`
  MODIFY `id_usuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `t_venta`
--
ALTER TABLE `t_venta`
  MODIFY `id_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `t_compra`
--
ALTER TABLE `t_compra`
  ADD CONSTRAINT `fk_empleado_compra` FOREIGN KEY (`t_empleado_id_empleado`) REFERENCES `t_empleado` (`id_empleado`),
  ADD CONSTRAINT `fk_proveedor_compra` FOREIGN KEY (`t_proveedor_id_proveedor`) REFERENCES `t_proveedor` (`id_proveedor`);

--
-- Filtros para la tabla `t_detalle_compra`
--
ALTER TABLE `t_detalle_compra`
  ADD CONSTRAINT `fk_compra` FOREIGN KEY (`t_compra_id_compra`) REFERENCES `t_compra` (`id_compra`),
  ADD CONSTRAINT `fk_producto` FOREIGN KEY (`t_producto_id_producto`) REFERENCES `t_producto` (`id_producto`);

--
-- Filtros para la tabla `t_detalle_venta`
--
ALTER TABLE `t_detalle_venta`
  ADD CONSTRAINT `fk_producto_venta` FOREIGN KEY (`t_producto_id_producto`) REFERENCES `t_producto` (`id_producto`),
  ADD CONSTRAINT `fk_venta` FOREIGN KEY (`t_venta_id_venta`) REFERENCES `t_venta` (`id_venta`);

--
-- Filtros para la tabla `t_empleado`
--
ALTER TABLE `t_empleado`
  ADD CONSTRAINT `fk_cargo_empleado` FOREIGN KEY (`t_cargo_empleado_id_cargo_empleado`) REFERENCES `t_cargo_empleado` (`id_cargo_empleado`);

--
-- Filtros para la tabla `t_permisos_temporales`
--
ALTER TABLE `t_permisos_temporales`
  ADD CONSTRAINT `t_permisos_temporales_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `t_usuario` (`id_usuario`);

--
-- Filtros para la tabla `t_producto`
--
ALTER TABLE `t_producto`
  ADD CONSTRAINT `fk_proveedor` FOREIGN KEY (`t_proveedor_id_proveedor`) REFERENCES `t_proveedor` (`id_proveedor`),
  ADD CONSTRAINT `fk_tipolinproducto` FOREIGN KEY (`t_tipolinproducto_cod_tipolinproducto`) REFERENCES `t_tipolinproducto` (`cod_tipolinproducto`);

--
-- Filtros para la tabla `t_usuario`
--
ALTER TABLE `t_usuario`
  ADD CONSTRAINT `fk_empleado_usuario` FOREIGN KEY (`t_empleado_id_empleado`) REFERENCES `t_empleado` (`id_empleado`),
  ADD CONSTRAINT `fk_tipousuario` FOREIGN KEY (`t_tipousuario_id_tipousuario`) REFERENCES `t_tipousuario` (`id_tipousuario`);

--
-- Filtros para la tabla `t_venta`
--
ALTER TABLE `t_venta`
  ADD CONSTRAINT `fk_cliente_venta` FOREIGN KEY (`t_cliente_id_cliente`) REFERENCES `t_cliente` (`id_cliente`),
  ADD CONSTRAINT `fk_empleado_venta` FOREIGN KEY (`t_empleado_id_empleado`) REFERENCES `t_empleado` (`id_empleado`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
