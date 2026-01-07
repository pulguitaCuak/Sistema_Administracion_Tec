SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `alumno` (
  `id` int(11) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `dni` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `alumnos` (
  `ID_ALUM` int(11) NOT NULL,
  `NOMBRE` varchar(50) DEFAULT NULL,
  `APELLIDO` varchar(50) DEFAULT NULL,
  `DNI` varchar(15) DEFAULT NULL,
  `FK_SEXO` int(11) DEFAULT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `alumno_curso_materia` (
  `ID_ALUM_CUR_MAT` int(11) NOT NULL,
  `FK_CUR_mat` int(11) DEFAULT NULL,
  `FK_PLAN` int(11) DEFAULT NULL,
  `FK_CIC_LEC` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `boletin` (
  `id` int(11) NOT NULL,
  `alumno_id` int(11) NOT NULL,
  `ciclo_lectivo` varchar(20) NOT NULL,
  `estado` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `campo_formacion` (
  `ID_CAMP` int(2) NOT NULL,
  `NOMBRE_CAMP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `cargos` (
  `id` int(11) NOT NULL,
  `cargo` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `carritos` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_herramienta` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `numero_serie` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `ciclo` (
  `ID_CICLO` int(2) NOT NULL,
  `NOMBRE_CICLO` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `ciclo_lectivo` (
  `ID_CIC_LEC` int(2) NOT NULL,
  `NOMBRE_CICLO_LECTIVO` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `curso` (
  `ID_CUR` int(11) NOT NULL,
  `ANIO` int(11) NOT NULL,
  `SECCION` int(11) NOT NULL,
  `FK_CICLO` int(11) NOT NULL,
  `FK_ESP` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `curso_materia` (
  `ID_CUR_MAT` int(11) NOT NULL,
  `Grupo` int(11) DEFAULT NULL,
  `CUPOF` varchar(15) DEFAULT NULL,
  `FK_CUR` int(11) DEFAULT NULL,
  `FK_MAT` int(11) DEFAULT NULL,
  `ID_hor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `curso_materia_docente` (
  `ID_cur_mat_doc` int(11) NOT NULL,
  `FK_doc` int(11) DEFAULT NULL,
  `FK_CUR_mat` int(11) DEFAULT NULL,
  `Fk_usu` int(11) DEFAULT NULL,
  `Fk_Sit` int(11) DEFAULT NULL,
  `Fecha_sit` date DEFAULT NULL,
  `FK_est` int(11) DEFAULT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `departamento` (
  `ID_DEP` int(2) NOT NULL,
  `NOMBRE_DEP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `docente` (
  `ID_DOC` int(11) NOT NULL,
  `NOMBRE` varchar(50) NOT NULL,
  `APELLIDO` varchar(50) NOT NULL,
  `DNI` varchar(20) DEFAULT NULL,
  `CUIL` varchar(20) DEFAULT NULL,
  `SEXO` varchar(15) DEFAULT NULL,
  `FECHA_NAC` date DEFAULT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `FK_est` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `especialidad` (
  `ID_ESP` int(11) NOT NULL,
  `NOMBRE_ESP` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `estado` (
  `ID_est` int(11) NOT NULL,
  `Tipo` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `horario` (
  `ID_HOR` int(11) NOT NULL,
  `modulo` varchar(7) DEFAULT NULL,
  `turno` varchar(15) DEFAULT NULL,
  `HORARIO` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `horario_curso_materia` (
  `ID_HOR_CUR_MAT` int(11) NOT NULL,
  `FK_CUR_mat` int(11) DEFAULT NULL,
  `FK_PLAN` int(11) DEFAULT NULL,
  `FK_HOR` int(11) DEFAULT NULL,
  `DIA` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `licencias` (
  `ID_LIC` int(11) NOT NULL,
  `FK_DOC` int(11) NOT NULL,
  `FK_CUR_MAT` int(11) NOT NULL,
  `FECHA_INICIO` date NOT NULL,
  `FECHA_FIN` date DEFAULT NULL,
  `MOTIVO` text DEFAULT NULL,
  `FECHA_REGISTRO` timestamp NOT NULL DEFAULT current_timestamp(),
  `FK_TIPO_LIC` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `materias` (
  `ID_MAT` int(11) NOT NULL,
  `NOMBRE_MAT` varchar(70) NOT NULL,
  `ANIO` int(11) NOT NULL,
  `MODULOS` int(11) NOT NULL,
  `FK_ESP` int(11) DEFAULT NULL,
  `FK_DEP` int(11) DEFAULT NULL,
  `FK_CAMP` int(11) DEFAULT NULL,
  `FK_RES` int(11) NOT NULL,
  `FK_CICLO` int(11) NOT NULL,
  `COD_PDD` varchar(5) DEFAULT NULL,
  `COD_CONTRALOR` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `perdidos` (
  `id` int(11) NOT NULL,
  `id_herramienta` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `motivo` varchar(255) NOT NULL,
  `fecha_perdida` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_profesor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `personal` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `dni` varchar(15) DEFAULT NULL,
  `cargo` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `planificaciones` (
  `ID_PLAN` int(11) NOT NULL,
  `FK_DOC` int(11) DEFAULT NULL,
  `FK_CIC_LEC` int(11) DEFAULT NULL,
  `FK_MAT` int(11) DEFAULT NULL,
  `PLANIFICACION` varchar(40) DEFAULT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `plan_cursomateria` (
  `ID_PLAN_CURMAT` int(11) NOT NULL,
  `FK_CUR_mat` int(11) DEFAULT NULL,
  `FK_PLAN` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `prestamos` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_profesor` int(11) NOT NULL,
  `nombre_alumno` varchar(255) NOT NULL,
  `curso` varchar(255) NOT NULL,
  `materia` varchar(255) NOT NULL,
  `estado` enum('prestado','devuelto') NOT NULL DEFAULT 'prestado',
  `fecha` datetime NOT NULL,
  `fecha_devolucion` datetime DEFAULT NULL,
  `informe` text NOT NULL,
  `localizado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `prestamo_detalles` (
  `id_prestamo` int(11) NOT NULL,
  `id_herramienta` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `numero_serie` varchar(255) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `localizado` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `profesores` (
`ID_DOC` int(11)
,`NOMBRE` varchar(50)
,`APELLIDO` varchar(50)
,`DNI` varchar(20)
,`CUIL` varchar(20)
,`SEXO` varchar(15)
,`FECHA_NAC` date
,`Fecha` timestamp
);

CREATE TABLE `promocion` (
  `id` int(11) NOT NULL,
  `boletin_id` int(11) NOT NULL,
  `materia_id` int(11) NOT NULL,
  `nota` double DEFAULT NULL,
  `tipo_promocion` varchar(20) NOT NULL DEFAULT 'No asignada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `resolucion` (
  `ID_RES` int(2) NOT NULL,
  `NOMBRE_RES` varchar(80) NOT NULL,
  `DESCRIPCION` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `scrap` (
  `id` int(11) NOT NULL,
  `id_herramienta` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `motivo` varchar(255) NOT NULL DEFAULT 'Scrap',
  `fecha_scrap` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_profesor` int(11) NOT NULL,
  `id_prestamo` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sector` (
  `id_sector` int(11) NOT NULL,
  `nombre_sector` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `sexo` (
  `ID_SEXO` int(11) NOT NULL,
  `DESCRIPCION` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `sit_rev` (
  `ID_sit` int(11) NOT NULL,
  `Tipo` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `stock_herramientas` (
  `id` int(11) NOT NULL,
  `nombre_herramienta` varchar(30) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `numero_serie` varchar(50) NOT NULL,
  `Tipo` varchar(200) NOT NULL,
  `unidad` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `stock_insumos` (
  `id` int(11) NOT NULL,
  `nombre_insumo` varchar(30) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tipo_de_licencia` (
  `ID_TIPO_LIC` int(11) NOT NULL,
  `NOMBRE_TIPO` varchar(100) NOT NULL,
  `DESCRIPCION` text DEFAULT NULL,
  `FECHA_REGISTRO` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `turno` (
  `ID_TURNO` int(11) NOT NULL,
  `NOMBRE_TURNO` varchar(50) NOT NULL,
  `HORARIO` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `usuario` (
  `ID_USU` int(11) NOT NULL,
  `FK_DOC` int(11) DEFAULT NULL,
  `Fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

CREATE TABLE `usuarios` (
  `id` int(20) NOT NULL,
  `nombre_usuario` text NOT NULL,
  `apellido_usuario` text NOT NULL,
  `user_usuario` varchar(30) NOT NULL,
  `pass_usuario` varchar(30) NOT NULL,
  `cargo_usuario` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
DROP TABLE IF EXISTS `profesores`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `profesores`  AS SELECT `docente`.`ID_DOC` AS `ID_DOC`, `docente`.`NOMBRE` AS `NOMBRE`, `docente`.`APELLIDO` AS `APELLIDO`, `docente`.`DNI` AS `DNI`, `docente`.`CUIL` AS `CUIL`, `docente`.`SEXO` AS `SEXO`, `docente`.`FECHA_NAC` AS `FECHA_NAC`, `docente`.`Fecha` AS `Fecha` FROM `docente` WHERE `docente`.`ID_DOC` > 50 ;


ALTER TABLE `alumno`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`ID_ALUM`),
  ADD KEY `FK_SEXO` (`FK_SEXO`);

ALTER TABLE `alumno_curso_materia`
  ADD PRIMARY KEY (`ID_ALUM_CUR_MAT`),
  ADD KEY `FK_CIC_LEC` (`FK_CIC_LEC`),
  ADD KEY `FK_CUR_mat` (`FK_CUR_mat`),
  ADD KEY `FK_PLAN` (`FK_PLAN`);

ALTER TABLE `boletin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_boletin_alumno` (`alumno_id`);

ALTER TABLE `campo_formacion`
  ADD PRIMARY KEY (`ID_CAMP`);

ALTER TABLE `cargos`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_herramienta` (`id_herramienta`);

ALTER TABLE `ciclo`
  ADD PRIMARY KEY (`ID_CICLO`);

ALTER TABLE `ciclo_lectivo`
  ADD PRIMARY KEY (`ID_CIC_LEC`);

ALTER TABLE `curso`
  ADD PRIMARY KEY (`ID_CUR`),
  ADD KEY `FK_ESP` (`FK_ESP`);

ALTER TABLE `curso_materia`
  ADD PRIMARY KEY (`ID_CUR_MAT`),
  ADD KEY `FK_CUR` (`FK_CUR`),
  ADD KEY `FK_MAT` (`FK_MAT`);

ALTER TABLE `curso_materia_docente`
  ADD PRIMARY KEY (`ID_cur_mat_doc`),
  ADD KEY `FK_doc` (`FK_doc`),
  ADD KEY `Fk_usu` (`Fk_usu`),
  ADD KEY `Fk_Sit` (`Fk_Sit`),
  ADD KEY `FK_est` (`FK_est`),
  ADD KEY `FK_CUR_mat` (`FK_CUR_mat`);

ALTER TABLE `departamento`
  ADD PRIMARY KEY (`ID_DEP`);

ALTER TABLE `docente`
  ADD PRIMARY KEY (`ID_DOC`),
  ADD KEY `fk_docente_estado` (`FK_est`);

ALTER TABLE `especialidad`
  ADD PRIMARY KEY (`ID_ESP`);

ALTER TABLE `estado`
  ADD PRIMARY KEY (`ID_est`);

ALTER TABLE `horario`
  ADD PRIMARY KEY (`ID_HOR`);

ALTER TABLE `horario_curso_materia`
  ADD PRIMARY KEY (`ID_HOR_CUR_MAT`),
  ADD KEY `FK_CUR_mat` (`FK_CUR_mat`),
  ADD KEY `FK_HOR` (`FK_HOR`);

ALTER TABLE `licencias`
  ADD PRIMARY KEY (`ID_LIC`),
  ADD KEY `FK_DOC` (`FK_DOC`),
  ADD KEY `FK_CUR_MAT` (`FK_CUR_MAT`),
  ADD KEY `fk_tipo_lic` (`FK_TIPO_LIC`);

ALTER TABLE `materias`
  ADD PRIMARY KEY (`ID_MAT`),
  ADD KEY `FK_ESP` (`FK_ESP`),
  ADD KEY `FK_DEP` (`FK_DEP`),
  ADD KEY `FK_RES` (`FK_RES`),
  ADD KEY `FK_CICLO` (`FK_CICLO`),
  ADD KEY `FK_CAMP` (`FK_CAMP`);

ALTER TABLE `perdidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_herramienta` (`id_herramienta`);

ALTER TABLE `personal`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `planificaciones`
  ADD PRIMARY KEY (`ID_PLAN`),
  ADD KEY `FK_DOC` (`FK_DOC`),
  ADD KEY `FK_CIC_LEC` (`FK_CIC_LEC`),
  ADD KEY `FK_MAT` (`FK_MAT`);

ALTER TABLE `plan_cursomateria`
  ADD PRIMARY KEY (`ID_PLAN_CURMAT`),
  ADD KEY `FK_CUR_mat` (`FK_CUR_mat`),
  ADD KEY `FK_PLAN` (`FK_PLAN`);

ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `fk_id_profesor` (`id_profesor`);

ALTER TABLE `prestamo_detalles`
  ADD KEY `id_prestamo` (`id_prestamo`),
  ADD KEY `FK_herramienta_detalle` (`id_herramienta`);

ALTER TABLE `promocion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_promocion_boletin` (`boletin_id`),
  ADD KEY `fk_promocion_materia` (`materia_id`);

ALTER TABLE `resolucion`
  ADD PRIMARY KEY (`ID_RES`);

ALTER TABLE `scrap`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_herramienta` (`id_herramienta`),
  ADD KEY `id_profesor` (`id_profesor`);

ALTER TABLE `sector`
  ADD PRIMARY KEY (`id_sector`);

ALTER TABLE `sexo`
  ADD PRIMARY KEY (`ID_SEXO`);

ALTER TABLE `sit_rev`
  ADD PRIMARY KEY (`ID_sit`);

ALTER TABLE `stock_herramientas`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `stock_insumos`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `tipo_de_licencia`
  ADD PRIMARY KEY (`ID_TIPO_LIC`);

ALTER TABLE `turno`
  ADD PRIMARY KEY (`ID_TURNO`);

ALTER TABLE `usuario`
  ADD PRIMARY KEY (`ID_USU`),
  ADD KEY `FK_DOC` (`FK_DOC`);

ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);


ALTER TABLE `alumno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `alumnos`
  MODIFY `ID_ALUM` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `alumno_curso_materia`
  MODIFY `ID_ALUM_CUR_MAT` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `boletin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `campo_formacion`
  MODIFY `ID_CAMP` int(2) NOT NULL AUTO_INCREMENT;

ALTER TABLE `cargos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `carritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `ciclo`
  MODIFY `ID_CICLO` int(2) NOT NULL AUTO_INCREMENT;

ALTER TABLE `ciclo_lectivo`
  MODIFY `ID_CIC_LEC` int(2) NOT NULL AUTO_INCREMENT;

ALTER TABLE `curso`
  MODIFY `ID_CUR` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `curso_materia`
  MODIFY `ID_CUR_MAT` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `curso_materia_docente`
  MODIFY `ID_cur_mat_doc` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `departamento`
  MODIFY `ID_DEP` int(2) NOT NULL AUTO_INCREMENT;

ALTER TABLE `docente`
  MODIFY `ID_DOC` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `especialidad`
  MODIFY `ID_ESP` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `estado`
  MODIFY `ID_est` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `horario`
  MODIFY `ID_HOR` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `horario_curso_materia`
  MODIFY `ID_HOR_CUR_MAT` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `licencias`
  MODIFY `ID_LIC` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `materias`
  MODIFY `ID_MAT` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `perdidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `personal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `planificaciones`
  MODIFY `ID_PLAN` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `plan_cursomateria`
  MODIFY `ID_PLAN_CURMAT` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `prestamos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `promocion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `resolucion`
  MODIFY `ID_RES` int(2) NOT NULL AUTO_INCREMENT;

ALTER TABLE `scrap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `sector`
  MODIFY `id_sector` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `sexo`
  MODIFY `ID_SEXO` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `sit_rev`
  MODIFY `ID_sit` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `stock_herramientas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `stock_insumos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `tipo_de_licencia`
  MODIFY `ID_TIPO_LIC` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `turno`
  MODIFY `ID_TURNO` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `usuario`
  MODIFY `ID_USU` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `usuarios`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT;


ALTER TABLE `alumnos`
  ADD CONSTRAINT `alumnos_ibfk_1` FOREIGN KEY (`FK_SEXO`) REFERENCES `sexo` (`ID_SEXO`);

ALTER TABLE `alumno_curso_materia`
  ADD CONSTRAINT `alumno_curso_materia_ibfk_1` FOREIGN KEY (`FK_CIC_LEC`) REFERENCES `ciclo_lectivo` (`ID_CIC_LEC`),
  ADD CONSTRAINT `alumno_curso_materia_ibfk_2` FOREIGN KEY (`FK_CUR_mat`) REFERENCES `curso_materia` (`ID_CUR_MAT`),
  ADD CONSTRAINT `alumno_curso_materia_ibfk_3` FOREIGN KEY (`FK_PLAN`) REFERENCES `planificaciones` (`ID_PLAN`);

ALTER TABLE `boletin`
  ADD CONSTRAINT `fk_boletin_alumno` FOREIGN KEY (`alumno_id`) REFERENCES `alumnos` (`ID_ALUM`);

ALTER TABLE `curso`
  ADD CONSTRAINT `curso_ibfk_1` FOREIGN KEY (`FK_ESP`) REFERENCES `especialidad` (`ID_ESP`);

ALTER TABLE `curso_materia`
  ADD CONSTRAINT `curso_materia_ibfk_1` FOREIGN KEY (`FK_CUR`) REFERENCES `curso` (`ID_CUR`),
  ADD CONSTRAINT `curso_materia_ibfk_2` FOREIGN KEY (`FK_MAT`) REFERENCES `materias` (`ID_MAT`);

ALTER TABLE `curso_materia_docente`
  ADD CONSTRAINT `curso_materia_docente_ibfk_1` FOREIGN KEY (`FK_doc`) REFERENCES `docente` (`ID_DOC`),
  ADD CONSTRAINT `curso_materia_docente_ibfk_2` FOREIGN KEY (`Fk_usu`) REFERENCES `usuario` (`ID_USU`),
  ADD CONSTRAINT `curso_materia_docente_ibfk_3` FOREIGN KEY (`Fk_Sit`) REFERENCES `sit_rev` (`ID_sit`),
  ADD CONSTRAINT `curso_materia_docente_ibfk_4` FOREIGN KEY (`FK_est`) REFERENCES `estado` (`ID_est`),
  ADD CONSTRAINT `curso_materia_docente_ibfk_5` FOREIGN KEY (`FK_CUR_mat`) REFERENCES `curso_materia` (`ID_CUR_MAT`);

ALTER TABLE `docente`
  ADD CONSTRAINT `fk_docente_estado` FOREIGN KEY (`FK_est`) REFERENCES `estado` (`ID_est`);

ALTER TABLE `horario_curso_materia`
  ADD CONSTRAINT `horario_curso_materia_ibfk_1` FOREIGN KEY (`FK_CUR_mat`) REFERENCES `curso_materia` (`ID_CUR_MAT`),
  ADD CONSTRAINT `horario_curso_materia_ibfk_2` FOREIGN KEY (`FK_HOR`) REFERENCES `horario` (`ID_HOR`);

ALTER TABLE `licencias`
  ADD CONSTRAINT `fk_tipo_lic` FOREIGN KEY (`FK_TIPO_LIC`) REFERENCES `tipo_de_licencia` (`ID_TIPO_LIC`),
  ADD CONSTRAINT `licencias_ibfk_1` FOREIGN KEY (`FK_DOC`) REFERENCES `docente` (`ID_DOC`),
  ADD CONSTRAINT `licencias_ibfk_2` FOREIGN KEY (`FK_CUR_MAT`) REFERENCES `curso_materia` (`ID_CUR_MAT`);

ALTER TABLE `materias`
  ADD CONSTRAINT `materias_ibfk_1` FOREIGN KEY (`FK_ESP`) REFERENCES `especialidad` (`ID_ESP`),
  ADD CONSTRAINT `materias_ibfk_2` FOREIGN KEY (`FK_DEP`) REFERENCES `departamento` (`ID_DEP`),
  ADD CONSTRAINT `materias_ibfk_3` FOREIGN KEY (`FK_RES`) REFERENCES `resolucion` (`ID_RES`),
  ADD CONSTRAINT `materias_ibfk_4` FOREIGN KEY (`FK_CICLO`) REFERENCES `ciclo` (`ID_CICLO`),
  ADD CONSTRAINT `materias_ibfk_5` FOREIGN KEY (`FK_CAMP`) REFERENCES `campo_formacion` (`ID_CAMP`);

ALTER TABLE `perdidos`
  ADD CONSTRAINT `perdidos_ibfk_1` FOREIGN KEY (`id_herramienta`) REFERENCES `stock_herramientas` (`id`) ON DELETE CASCADE;

ALTER TABLE `planificaciones`
  ADD CONSTRAINT `planificaciones_ibfk_1` FOREIGN KEY (`FK_DOC`) REFERENCES `docente` (`ID_DOC`),
  ADD CONSTRAINT `planificaciones_ibfk_2` FOREIGN KEY (`FK_CIC_LEC`) REFERENCES `ciclo_lectivo` (`ID_CIC_LEC`),
  ADD CONSTRAINT `planificaciones_ibfk_3` FOREIGN KEY (`FK_MAT`) REFERENCES `materias` (`ID_MAT`);

ALTER TABLE `plan_cursomateria`
  ADD CONSTRAINT `plan_cursomateria_ibfk_1` FOREIGN KEY (`FK_CUR_mat`) REFERENCES `curso_materia` (`ID_CUR_MAT`),
  ADD CONSTRAINT `plan_cursomateria_ibfk_2` FOREIGN KEY (`FK_PLAN`) REFERENCES `planificaciones` (`ID_PLAN`);

ALTER TABLE `prestamos`
  ADD CONSTRAINT `fk_id_profesor` FOREIGN KEY (`id_profesor`) REFERENCES `docente` (`ID_DOC`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `prestamos_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`);

ALTER TABLE `prestamo_detalles`
  ADD CONSTRAINT `FK_herramienta_detalle` FOREIGN KEY (`id_herramienta`) REFERENCES `stock_herramientas` (`id`),
  ADD CONSTRAINT `prestamo_detalles_ibfk_1` FOREIGN KEY (`id_prestamo`) REFERENCES `prestamos` (`id`) ON DELETE CASCADE;

ALTER TABLE `promocion`
  ADD CONSTRAINT `fk_promocion_boletin` FOREIGN KEY (`boletin_id`) REFERENCES `boletin` (`id`),
  ADD CONSTRAINT `fk_promocion_materia` FOREIGN KEY (`materia_id`) REFERENCES `materias` (`ID_MAT`);

ALTER TABLE `scrap`
  ADD CONSTRAINT `scrap_ibfk_1` FOREIGN KEY (`id_herramienta`) REFERENCES `stock_herramientas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scrap_ibfk_2` FOREIGN KEY (`id_profesor`) REFERENCES `docente` (`ID_DOC`) ON DELETE CASCADE;

ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`FK_DOC`) REFERENCES `docente` (`ID_DOC`);
COMMIT;
