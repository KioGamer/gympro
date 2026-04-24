-- ============================================================
-- GymPro SaaS - Schema DDL (MySQL 8.0+ / MariaDB 10.6+)
-- Multi-tenant: empresa_id + sede_id en todas las tablas
-- Charset: utf8mb4  |  Engine: InnoDB
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -----------------------------------------------------------
-- 1. EMPRESAS (Tenants)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `empresas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre`            VARCHAR(150) NOT NULL,
    `nit_rtn`           VARCHAR(20)  DEFAULT NULL COMMENT 'RTN Honduras o equivalente',
    `direccion`         TEXT         DEFAULT NULL,
    `telefono`          VARCHAR(20)  DEFAULT NULL,
    `email`             VARCHAR(150) DEFAULT NULL,
    `logo`              VARCHAR(255) DEFAULT NULL,
    `limite_sedes`      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `sedes_pagadas`     TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Sedes cuyo pago ha sido validado por SuperAdmin',
    `activa`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_activa` (`activa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 2. SEDES (Branches)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sedes` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `nombre`            VARCHAR(150) NOT NULL,
    `direccion`         TEXT         DEFAULT NULL,
    `telefono`          VARCHAR(20)  DEFAULT NULL,
    `email`             VARCHAR(150) DEFAULT NULL,
    `activa`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa` (`empresa_id`),
    INDEX `idx_activa`  (`activa`),
    CONSTRAINT `fk_sedes_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 3. ROLES
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `roles` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `nombre`            VARCHAR(50)  NOT NULL UNIQUE COMMENT 'superadmin, dueno, gerente, ventas',
    `descripcion`       VARCHAR(255) DEFAULT NULL,
    `nivel`             TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Jerarquía: 1=SuperAdmin, 2=Dueño, 3=Gerente, 4=Ventas',
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Roles iniciales
INSERT INTO `roles` (`nombre`, `descripcion`, `nivel`) VALUES
    ('superadmin', 'Administrador de la plataforma SaaS', 1),
    ('dueno',      'Dueño de empresa / gimnasio',         2),
    ('gerente',    'Gerente de sede',                      3),
    ('ventas',     'Operador de punto de venta',           4);

-- -----------------------------------------------------------
-- 4. USUARIOS (Users – todos los roles)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED DEFAULT NULL COMMENT 'NULL para SuperAdmin',
    `sede_id`           INT UNSIGNED DEFAULT NULL COMMENT 'NULL para SuperAdmin y Dueño',
    `rol_id`            INT UNSIGNED NOT NULL,
    `nombre`            VARCHAR(100) NOT NULL,
    `apellido`          VARCHAR(100) NOT NULL,
    `email`             VARCHAR(150) NOT NULL,
    `password_hash`     VARCHAR(255) NOT NULL,
    `telefono`          VARCHAR(20)  DEFAULT NULL,
    `avatar`            VARCHAR(255) DEFAULT NULL,
    `activo`            TINYINT(1)   NOT NULL DEFAULT 1,
    `login_attempts`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `lock_until`        DATETIME     DEFAULT NULL,
    `last_login`        DATETIME     DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE INDEX `uq_email` (`email`),
    INDEX `idx_empresa`  (`empresa_id`),
    INDEX `idx_sede`     (`sede_id`),
    INDEX `idx_rol`      (`rol_id`),
    INDEX `idx_activo`   (`activo`),
    CONSTRAINT `fk_usuarios_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_usuarios_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_usuarios_rol` FOREIGN KEY (`rol_id`)
        REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 5. CLIENTES (pertenecen a empresa, itineran entre sedes)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clientes` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_registro_id`  INT UNSIGNED NOT NULL COMMENT 'Sede donde se registró',
    `identidad`         VARCHAR(20)  DEFAULT NULL COMMENT 'DNI / Identidad Honduras',
    `nombre`            VARCHAR(100) NOT NULL,
    `apellido`          VARCHAR(100) NOT NULL,
    `email`             VARCHAR(150) DEFAULT NULL,
    `telefono`          VARCHAR(20)  DEFAULT NULL,
    `fecha_nacimiento`  DATE         DEFAULT NULL,
    `genero`            ENUM('M','F','Otro') DEFAULT NULL,
    `direccion`         TEXT         DEFAULT NULL,
    `foto`              VARCHAR(255) DEFAULT NULL,
    `contacto_emergencia`    VARCHAR(100) DEFAULT NULL,
    `telefono_emergencia`    VARCHAR(20)  DEFAULT NULL,
    `condicion_medica`       TEXT         DEFAULT NULL,
    `activo`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa`      (`empresa_id`),
    INDEX `idx_sede_registro` (`sede_registro_id`),
    INDEX `idx_identidad`    (`identidad`),
    INDEX `idx_activo`       (`activo`),
    INDEX `idx_nombre`       (`nombre`, `apellido`),
    CONSTRAINT `fk_clientes_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_clientes_sede` FOREIGN KEY (`sede_registro_id`)
        REFERENCES `sedes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 6. MEMBRESÍAS (Planes / Tipos de membresía)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `membresias` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `nombre`            VARCHAR(100) NOT NULL COMMENT 'Ej: Mensual, Trimestral, Anual',
    `descripcion`       TEXT         DEFAULT NULL,
    `duracion_dias`     SMALLINT UNSIGNED NOT NULL DEFAULT 30,
    `precio`            DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `moneda`            CHAR(3)       NOT NULL DEFAULT 'HNL',
    `activa`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa` (`empresa_id`),
    INDEX `idx_activa`  (`activa`),
    CONSTRAINT `fk_membresias_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 7. CLIENTES_MEMBRESIAS (Suscripciones activas)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `clientes_membresias` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL COMMENT 'Sede donde se vendió',
    `cliente_id`        INT UNSIGNED NOT NULL,
    `membresia_id`      INT UNSIGNED NOT NULL,
    `fecha_inicio`      DATE         NOT NULL,
    `fecha_fin`         DATE         NOT NULL,
    `precio_pagado`     DECIMAL(10,2) NOT NULL,
    `estado`            ENUM('activa','vencida','cancelada','congelada') NOT NULL DEFAULT 'activa',
    `venta_id`          INT UNSIGNED DEFAULT NULL COMMENT 'Referencia a la venta en POS',
    `notas`             TEXT         DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa`    (`empresa_id`),
    INDEX `idx_sede`       (`sede_id`),
    INDEX `idx_cliente`    (`cliente_id`),
    INDEX `idx_membresia`  (`membresia_id`),
    INDEX `idx_estado`     (`estado`),
    INDEX `idx_fecha_fin`  (`fecha_fin`),
    CONSTRAINT `fk_cm_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cm_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_cm_cliente` FOREIGN KEY (`cliente_id`)
        REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cm_membresia` FOREIGN KEY (`membresia_id`)
        REFERENCES `membresias` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 8. COMBOS / OFERTAS
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `combos_ofertas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `nombre`            VARCHAR(150) NOT NULL COMMENT 'Ej: Plan Pareja',
    `descripcion`       TEXT         DEFAULT NULL,
    `tipo`              ENUM('porcentaje','monto_fijo','2x1','combo') NOT NULL DEFAULT 'porcentaje',
    `valor_descuento`   DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT '% o monto según tipo',
    `min_personas`      TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Mínimo de personas para aplicar',
    `membresia_id`      INT UNSIGNED DEFAULT NULL COMMENT 'Si aplica solo a una membresía específica',
    `fecha_inicio`      DATE         DEFAULT NULL,
    `fecha_fin`         DATE         DEFAULT NULL,
    `activo`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa`  (`empresa_id`),
    INDEX `idx_activo`   (`activo`),
    INDEX `idx_fechas`   (`fecha_inicio`, `fecha_fin`),
    CONSTRAINT `fk_combos_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_combos_membresia` FOREIGN KEY (`membresia_id`)
        REFERENCES `membresias` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 9. INVENTARIO (local por sede)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inventario` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `codigo_barras`     VARCHAR(50)  DEFAULT NULL,
    `nombre`            VARCHAR(150) NOT NULL,
    `descripcion`       TEXT         DEFAULT NULL,
    `categoria`         VARCHAR(80)  DEFAULT NULL,
    `precio_compra`     DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `precio_venta`      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `stock`             INT          NOT NULL DEFAULT 0,
    `stock_minimo`      INT          NOT NULL DEFAULT 5 COMMENT 'Alerta si stock <= stock_minimo',
    `unidad`            VARCHAR(20)  NOT NULL DEFAULT 'unidad',
    `imagen`            VARCHAR(255) DEFAULT NULL,
    `activo`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa`      (`empresa_id`),
    INDEX `idx_sede`         (`sede_id`),
    INDEX `idx_codigo`       (`codigo_barras`),
    INDEX `idx_categoria`    (`categoria`),
    INDEX `idx_stock_alert`  (`stock`, `stock_minimo`),
    CONSTRAINT `fk_inventario_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_inventario_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 10. MOVIMIENTOS DE INVENTARIO (entradas / salidas)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `inventario_movimientos` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `inventario_id`     INT UNSIGNED NOT NULL,
    `tipo`              ENUM('entrada','salida','ajuste') NOT NULL,
    `cantidad`          INT          NOT NULL,
    `stock_anterior`    INT          NOT NULL,
    `stock_nuevo`       INT          NOT NULL,
    `motivo`            VARCHAR(255) DEFAULT NULL,
    `usuario_id`        INT UNSIGNED DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_inventario` (`inventario_id`),
    INDEX `idx_sede`       (`sede_id`),
    INDEX `idx_tipo`       (`tipo`),
    CONSTRAINT `fk_mov_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_mov_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_mov_inventario` FOREIGN KEY (`inventario_id`)
        REFERENCES `inventario` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_mov_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 11. VENTAS (Cabecera – POS)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ventas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `cliente_id`        INT UNSIGNED DEFAULT NULL,
    `usuario_id`        INT UNSIGNED NOT NULL COMMENT 'Vendedor / cajero',
    `numero_factura`    VARCHAR(50)  DEFAULT NULL COMMENT 'Número fiscal CAI',
    `tipo_documento`    ENUM('factura','recibo') NOT NULL DEFAULT 'recibo',
    `subtotal`          DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `descuento`         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `impuesto`          DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total`             DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `combo_oferta_id`   INT UNSIGNED DEFAULT NULL,
    `metodo_pago`       ENUM('efectivo','tarjeta','transferencia','mixto') NOT NULL DEFAULT 'efectivo',
    `estado`            ENUM('completada','anulada','pendiente') NOT NULL DEFAULT 'completada',
    `notas`             TEXT         DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa`       (`empresa_id`),
    INDEX `idx_sede`          (`sede_id`),
    INDEX `idx_cliente`       (`cliente_id`),
    INDEX `idx_usuario`       (`usuario_id`),
    INDEX `idx_factura`       (`numero_factura`),
    INDEX `idx_estado`        (`estado`),
    INDEX `idx_fecha`         (`created_at`),
    CONSTRAINT `fk_ventas_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_ventas_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ventas_cliente` FOREIGN KEY (`cliente_id`)
        REFERENCES `clientes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_ventas_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_ventas_combo` FOREIGN KEY (`combo_oferta_id`)
        REFERENCES `combos_ofertas` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 12. DETALLE VENTAS (Líneas de la venta)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `detalle_ventas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `venta_id`          INT UNSIGNED NOT NULL,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `tipo_item`         ENUM('membresia','producto','servicio') NOT NULL,
    `item_id`           INT UNSIGNED NOT NULL COMMENT 'ID de membresía o producto según tipo_item',
    `descripcion`       VARCHAR(255) NOT NULL,
    `cantidad`          SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    `precio_unitario`   DECIMAL(10,2) NOT NULL,
    `descuento`         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `subtotal`          DECIMAL(10,2) NOT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_venta`    (`venta_id`),
    INDEX `idx_empresa`  (`empresa_id`),
    INDEX `idx_tipo`     (`tipo_item`, `item_id`),
    CONSTRAINT `fk_dv_venta` FOREIGN KEY (`venta_id`)
        REFERENCES `ventas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_dv_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_dv_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 13. ASISTENCIAS (Check-in – itinerancia entre sedes)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `asistencias` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL COMMENT 'Sede donde hace check-in',
    `cliente_id`        INT UNSIGNED NOT NULL,
    `fecha_hora`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `tipo`              ENUM('entrada','salida') NOT NULL DEFAULT 'entrada',
    `metodo`            ENUM('manual','qr','huella','tarjeta') NOT NULL DEFAULT 'manual',
    `usuario_id`        INT UNSIGNED DEFAULT NULL COMMENT 'Quién registró (si fue manual)',
    `notas`             VARCHAR(255) DEFAULT NULL,
    INDEX `idx_empresa`  (`empresa_id`),
    INDEX `idx_sede`     (`sede_id`),
    INDEX `idx_cliente`  (`cliente_id`),
    INDEX `idx_fecha`    (`fecha_hora`),
    INDEX `idx_cliente_fecha` (`cliente_id`, `fecha_hora`),
    CONSTRAINT `fk_asist_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_asist_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_asist_cliente` FOREIGN KEY (`cliente_id`)
        REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_asist_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 14. CONFIGURACIÓN FACTURACIÓN CAI (Honduras)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `config_facturacion_cai` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `cai`               VARCHAR(50)  NOT NULL COMMENT 'Clave de Autorización de Impresión',
    `rango_inicio`      VARCHAR(30)  NOT NULL COMMENT 'Ej: 000-001-01-00000001',
    `rango_fin`         VARCHAR(30)  NOT NULL COMMENT 'Ej: 000-001-01-00001000',
    `numero_actual`     VARCHAR(30)  NOT NULL COMMENT 'Siguiente número a emitir',
    `fecha_limite`      DATE         NOT NULL COMMENT 'Fecha límite de emisión',
    `punto_emision`     VARCHAR(10)  NOT NULL DEFAULT '001',
    `tipo_documento`    ENUM('factura','recibo') NOT NULL DEFAULT 'factura',
    `activo`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa`  (`empresa_id`),
    INDEX `idx_sede`     (`sede_id`),
    INDEX `idx_activo`   (`activo`),
    UNIQUE INDEX `uq_cai_sede` (`cai`, `sede_id`),
    CONSTRAINT `fk_cai_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cai_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 15. CAJAS (Apertura / cierre por sede)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cajas` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `usuario_id`        INT UNSIGNED NOT NULL,
    `monto_apertura`    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `monto_cierre`      DECIMAL(12,2) DEFAULT NULL,
    `monto_esperado`    DECIMAL(12,2) DEFAULT NULL,
    `diferencia`        DECIMAL(12,2) DEFAULT NULL,
    `estado`            ENUM('abierta','cerrada') NOT NULL DEFAULT 'abierta',
    `apertura_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `cierre_at`         DATETIME     DEFAULT NULL,
    `notas`             TEXT         DEFAULT NULL,
    INDEX `idx_empresa` (`empresa_id`),
    INDEX `idx_sede`    (`sede_id`),
    INDEX `idx_estado`  (`estado`),
    CONSTRAINT `fk_cajas_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cajas_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_cajas_usuario` FOREIGN KEY (`usuario_id`)
        REFERENCES `usuarios` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 16. ENTRENADORES (locales por sede)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `entrenadores` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `sede_id`           INT UNSIGNED NOT NULL,
    `nombre`            VARCHAR(100) NOT NULL,
    `apellido`          VARCHAR(100) NOT NULL,
    `especialidad`      VARCHAR(100) DEFAULT NULL,
    `telefono`          VARCHAR(20)  DEFAULT NULL,
    `email`             VARCHAR(150) DEFAULT NULL,
    `foto`              VARCHAR(255) DEFAULT NULL,
    `activo`            TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa` (`empresa_id`),
    INDEX `idx_sede`    (`sede_id`),
    INDEX `idx_activo`  (`activo`),
    CONSTRAINT `fk_entrenadores_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_entrenadores_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 17. PAGOS DE SEDES (validación manual SuperAdmin)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `pagos_sedes` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED NOT NULL,
    `cantidad_sedes`    TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `monto`             DECIMAL(10,2) NOT NULL,
    `comprobante`       VARCHAR(255) DEFAULT NULL,
    `estado`            ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
    `aprobado_por`      INT UNSIGNED DEFAULT NULL COMMENT 'ID del SuperAdmin que aprobó',
    `notas`             TEXT         DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_empresa` (`empresa_id`),
    INDEX `idx_estado`  (`estado`),
    CONSTRAINT `fk_pagos_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pagos_aprobador` FOREIGN KEY (`aprobado_por`)
        REFERENCES `usuarios` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 18. CONFIGURACIÓN DEL SISTEMA
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `configuracion` (
    `id`                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `clave`             VARCHAR(100) NOT NULL,
    `valor`             TEXT         DEFAULT NULL,
    `empresa_id`        INT UNSIGNED DEFAULT NULL COMMENT 'NULL = configuración global',
    `sede_id`           INT UNSIGNED DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE INDEX `uq_clave_scope` (`clave`, `empresa_id`, `sede_id`),
    CONSTRAINT `fk_config_empresa` FOREIGN KEY (`empresa_id`)
        REFERENCES `empresas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_config_sede` FOREIGN KEY (`sede_id`)
        REFERENCES `sedes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 19. LOG DE AUDITORÍA
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `audit_log` (
    `id`                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `empresa_id`        INT UNSIGNED DEFAULT NULL,
    `sede_id`           INT UNSIGNED DEFAULT NULL,
    `usuario_id`        INT UNSIGNED DEFAULT NULL,
    `accion`            VARCHAR(50)  NOT NULL COMMENT 'create, update, delete, login, logout',
    `tabla_afectada`    VARCHAR(50)  DEFAULT NULL,
    `registro_id`       INT UNSIGNED DEFAULT NULL,
    `datos_anteriores`  JSON         DEFAULT NULL,
    `datos_nuevos`      JSON         DEFAULT NULL,
    `ip`                VARCHAR(45)  DEFAULT NULL,
    `user_agent`        VARCHAR(255) DEFAULT NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_empresa`  (`empresa_id`),
    INDEX `idx_usuario`  (`usuario_id`),
    INDEX `idx_accion`   (`accion`),
    INDEX `idx_tabla`    (`tabla_afectada`),
    INDEX `idx_fecha`    (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
