USE textilia_ai;

INSERT INTO usuarios (nombre, usuario, password_hash, rol, activo) VALUES
('Ana Operaria', 'operario', '$2y$10$AjVqUt1mGfWcXcj0197hZedG8C2zRXyOUlNyp4OsGmcMcU72zo1Gi', 'operario', 1),
('Carlos Supervisor', 'supervisor', '$2y$10$0d2fI6nq1Jyyc.SzkFPTPuL8IWHKiD/vOGxzl/wfGrZ77coMgEY0q', 'supervisor', 1),
('Lucia Planeamiento', 'planeamiento', '$2y$10$CAMW3uEFzaRhIqziMTvwmeyX8o5k4ZLZmTDlE.PZZDTJAwJfmaQuO', 'planeamiento', 1);

INSERT INTO categorias (nombre, descripcion) VALUES
('Procedimientos operativos', 'Instrucciones y pasos de trabajo en planta'),
('Calidad', 'Controles y criterios de calidad'),
('Seguridad', 'Medidas de seguridad y reporte de riesgos'),
('Mantenimiento', 'Reporte y atención básica de equipos');

INSERT INTO fuentes (nombre_documento, referencia, fecha, version) VALUES
('Manual de Operaciones de Corte', 'MOP-CORTE-01', '2026-11-10', 'v1.2'),
('Procedimiento de Control de Calidad', 'PROC-CAL-02', '2026-10-05', 'v1.0'),
('Protocolo de Seguridad en Planta', 'SEG-PLANTA-03', '2026-09-20', 'v2.0'),
('Instructivo de Reporte de Fallas', 'MANT-REP-01', '2026-11-01', 'v1.1'),
('Plan de Producción Textil', 'PLAN-PROD-05', '2026-12-01', 'v1.0'),
('Matriz de incidencias de planta', 'INC-PLANTA-01', '2026-12-14', 'v1.0'),
('Guía de Seguridad y Salud Ocupacional', 'SST-TDV-01', '2026-12-14', 'v1.0'),
('Procedimiento de Quejas y Denuncias', 'PROC-QD-01', '2026-12-14', 'v1.0');

INSERT INTO responsables (area, rol, contacto, activo) VALUES
('Mantenimiento', 'Jefe de Mantenimiento', 'mant@textilia.local', 1),
('Calidad', 'Coordinador de Calidad', 'calidad@textilia.local', 1),
('Producción', 'Supervisor de Línea', 'linea@textilia.local', 1),
('Planeamiento', 'Analista de Planeamiento', 'planeamiento@textilia.local', 1),
('Seguridad', 'Responsable de Seguridad', 'seguridad@textilia.local', 1),
('SST', 'Responsable de SST', 'sst@textilia.local', 1),
('Abastecimiento', 'Responsable de Abastecimiento', 'abastecimiento@textilia.local', 1);

INSERT INTO base_conocimientos (categoria_id, pregunta, respuesta, palabras_clave, sinonimos, fuente_id, version, fecha_actualizacion, estado) VALUES
(1, '¿Cómo reporto una falla de máquina?', 'Detenga la máquina de forma segura, coloque la señal de equipo fuera de servicio, avise a su supervisor de línea y registre la falla en el formato de mantenimiento indicando código de máquina, hora y descripción del problema. No intente reparaciones no autorizadas.', 'falla,maquina,reporte,averia,mantenimiento,detener', 'malograda,dañada,no prende,no funciona,descompuesta', 4, 'v1.1', '2026-11-01 09:00:00', 1),
(1, '¿Cuál es el procedimiento para iniciar una orden de corte?', 'Verifique la orden de producción, confirme tela y cantidad, revise el molde aprobado, inspeccione la mesa de corte y registre el inicio en la hoja de control antes de cortar.', 'corte,orden,iniciar,procedimiento,tela,molde', 'empezar corte,comenzar orden,arrancar corte', 1, 'v1.2', '2026-11-10 08:30:00', 1),
(2, '¿Qué hago si encuentro una prenda con defecto?', 'Separe la prenda defectuosa, identifíquela con etiqueta de no conforme, registre el defecto en el formato de calidad y comunique al coordinador de calidad para su evaluación.', 'defecto,prenda,calidad,no conforme,rechazo', 'mala,fallada,manchada,rota,error', 2, 'v1.0', '2026-10-05 10:00:00', 1),
(3, '¿Qué debo hacer ante un accidente en planta?', 'Detenga la actividad cercana si es seguro, active el aviso al responsable de seguridad y al supervisor, brinde apoyo según protocolo y no mueva al afectado salvo riesgo mayor. Registre el incidente en el formato correspondiente.', 'accidente,seguridad,planta,emergencia,lesion', 'caida,golpe,herido,incidente', 3, 'v2.0', '2026-09-20 11:00:00', 1),
(1, '¿Cómo solicito material para producción?', 'Revise el requerimiento de la orden, confirme stock disponible con almacén y solicite el material con el vale firmado por el supervisor de línea. Registre código de orden y cantidad entregada.', 'material,solicitar,produccion,almacen,vale', 'pedir tela,pedir insumos,abastecimiento', 5, 'v1.0', '2026-12-01 08:00:00', 1),
(4, '¿A quién aviso si una máquina se detiene inesperadamente?', 'Avise primero al supervisor de línea para asegurar el área y luego al jefe de mantenimiento. Registre hora de parada, máquina y síntoma observado.', 'maquina,detiene,parada,aviso,mantenimiento,supervisor', 'se paro,se apago,paro inesperado', 4, 'v1.1', '2026-11-01 09:30:00', 1),
(2, '¿Cómo se realiza el control de calidad al finalizar el lote?', 'Al finalizar el lote, tome la muestra definida, verifique medidas, costuras y acabado según ficha técnica, registre resultados y marque el lote como aprobado u observado.', 'control,calidad,lote,finalizar,inspeccion', 'revision final,verificar lote,terminar lote', 2, 'v1.0', '2026-10-05 10:30:00', 1),
(4, '¿Qué hago si se rompen los hilos o las agujas?', 'Detenga la máquina de forma segura, revise tensión, aguja y remalle solo dentro de su alcance autorizado. Si persiste la rotura, puntadas saltadas o desajuste de tensión, avise a Mantenimiento indicando máquina, hora y repuesto requerido.', 'hilos,agujas,rotura,puntadas,tension,remalle,calibracion', 'se rompe el hilo,aguja rota,puntadas saltadas,tension alta', 6, 'v1.0', '2026-12-14 10:00:00', 1),
(2, '¿Qué hago si el lote de tela cambia de tono o se encoge?', 'Separe el lote observado, conserve la etiqueta de identificación y comunique de inmediato a Calidad. No mezcle lotes con diferencia de tono ni continúe con rollos con fallas de origen o hilos de baja resistencia hasta la evaluación.', 'tono,lote,tintoreria,encogimiento,rollos,hilos,resistencia', 'tela mas oscura,tejido encogido,rollo defectuoso,hilos debiles', 6, 'v1.0', '2026-12-14 10:05:00', 1),
(1, '¿Cómo actúo ante piezas cortadas con medidas desfasadas o retrabajo?', 'Marque las piezas como no conformes, no las mezcle con la producción correcta y avise al Supervisor de Línea. Registre la cantidad en compostura o retrabajo y el tiempo de espera para identificar el cuello de botella.', 'medidas,desfasadas,reproceso,retrabajo,compostura,cuello de botella', 'piezas mal cortadas,rework,esperando piezas,desbalanceo', 6, 'v1.0', '2026-12-14 10:10:00', 1),
(3, '¿Qué reporto si tengo dolor lumbar o tendinitis?', 'Interrumpa la postura forzada, informe al Supervisor de Línea y registre el malestar en SST. No ignore fatiga muscular, dolores cervicales o lumbares repetitivos; solicite evaluación ergonómica y rotación de puesto.', 'tendinitis,dolor lumbar,cervical,fatiga,postura,ergonomia', 'me duele la espalda,dolor de cuello,fatiga muscular,lesion', 7, 'v1.0', '2026-12-14 10:15:00', 1),
(3, '¿Qué hago si me pincho con una aguja o me corto?', 'Lave la zona, aplique la atención básica autorizada y avise de inmediato a SST y al supervisor. Registre el pinchazo, corte superficial o atrapamiento, y verifique que las guardas de seguridad estén correctamente colocadas.', 'pinchazo,aguja,corte,guardas,atrapamiento,accidente', 'me pinche,herida,corte superficial,sin guarda', 7, 'v1.0', '2026-12-14 10:20:00', 1),
(3, '¿Cómo reporto pelusa, ruido, calor o poca luz?', 'Comunique la condición a SST indicando la estación de trabajo. Use los EPP correspondientes, reporte exposición continua a pelusa o microfibras, ruido de maquinaria, calor o vapor en tintorería y planchado, e iluminación insuficiente en inspección.', 'pelusa,microfibras,ruido,calor,vapor,iluminacion,inspeccion', 'mucho polvo,calor,planchado,poca luz,zona ruidosa', 7, 'v1.0', '2026-12-14 10:25:00', 1),
(1, '¿Cómo registro una parada que no depende de mí?', 'Anote hora, máquina y motivo de la parada, avise al Supervisor de Línea y registre el evento para Planeamiento. Las paradas no imputables al operario y los cambios frecuentes de estilo o modelo deben quedar documentados para ajustar la meta diaria.', 'cuota,meta,parada,estilo,modelo,planeamiento,eficiencia', 'no alcanzo la meta,cambio de modelo,parada de maquina,curva de aprendizaje', 8, 'v1.0', '2026-12-14 10:30:00', 1),
(1, '¿A quién aviso si faltan etiquetas o botones?', 'Aviso al Responsable de Abastecimiento con el código de orden y la lista de avíos faltantes. Si además hay desorden en pasillos o estaciones, registre la zona para corregirlo antes de continuar.', 'avios,etiquetas,botones,hilos,desorden,pasillos,abastecimiento', 'no hay botones,sin etiquetas,pasillo desordenado,faltan hilos', 8, 'v1.0', '2026-12-14 10:35:00', 1),
(3, '¿Dónde presento una queja o denuncia?', 'Use el Procedimiento de Quejas y Denuncias de Textil del Valle. Puede canalizar reclamos operativos, laborales o de seguridad ante SST; las supervisiones de seguridad industrial también pueden ser fiscalizadas por Sunafil.', 'queja,denuncia,reclamo,sunafil,seguridad industrial,reporte', 'reclamo laboral,procedimiento quejas,seguridad industrial', 7, 'v1.0', '2026-12-14 10:40:00', 1);

INSERT INTO pedidos (codigo, etapa, ubicacion, avance, estado, fecha_actualizacion) VALUES
('PED-001', 'Corte', 'Mesa de corte 2', 35, 'En proceso', '2026-12-14 08:15:00'),
('PED-002', 'Costura', 'Línea de costura A', 60, 'En proceso', '2026-12-14 09:00:00'),
('PED-003', 'Control de calidad', 'Área de inspección', 85, 'En proceso', '2026-12-14 09:30:00'),
('PED-004', 'Empaque', 'Almacén de producto terminado', 100, 'Completado', '2026-12-13 16:00:00'),
('PED-005', 'Habilitado', 'Almacén de materiales', 10, 'En proceso', '2026-12-14 07:45:00');

INSERT INTO incidencias (tipo, descripcion, palabras_clave, responsable_id, prioridad, estado, fecha_registro) VALUES
('Falla de máquina', 'La máquina se detiene, no enciende o presenta funcionamiento anormal.', 'maquina,averiada,no enciende,detenida,falla', 1, 'alta', 'Activo', '2026-12-01 08:00:00'),
('Defecto de calidad', 'Prendas con medidas, costuras o acabado fuera de especificación.', 'defecto,medidas,costuras,acabado,rechazo', 2, 'media', 'Activo', '2026-12-01 08:00:00'),
('Falta de material', 'No hay tela, hilos o insumos necesarios para continuar la orden.', 'tela,hilos,insumos,avios,sin material', 7, 'alta', 'Activo', '2026-12-01 08:00:00'),
('Retraso en producción', 'La orden presenta atraso frente al plan programado.', 'atraso,plan,meta,cuota,produccion', 4, 'media', 'Activo', '2026-12-01 08:00:00'),
('Accidente o riesgo de seguridad', 'Evento o condición que puede afectar la integridad del personal.', 'accidente,riesgo,seguridad,lesion', 6, 'alta', 'Activo', '2026-12-01 08:00:00'),
('Fallas en maquinaria y calibración', 'Rotura constante de hilos o agujas, puntadas saltadas, desajuste de tensión en máquinas de costura o remalle y falta de mantenimiento preventivo o repuestos a tiempo.', 'hilos,agujas,puntadas,tension,calibracion,mantenimiento,repuestos,remalle', 1, 'alta', 'Activo', '2026-12-14 08:00:00'),
('Problemas con materia prima', 'Variaciones de tono entre lotes de tintorería, encogimiento irregular del tejido de punto, rollos con fallas de origen o hilos de baja resistencia que frenan el ritmo del operario.', 'tono,lotes,tintoreria,encogimiento,rollos,hilos,resistencia,materia prima', 2, 'alta', 'Activo', '2026-12-14 08:05:00'),
('Reprocesos y cuellos de botella', 'Piezas cortadas con medidas desfasadas, desbalanceo en las líneas de costura, tiempos muertos esperando alimentación de piezas y acumulación de prendas para compostura o retrabajo.', 'reproceso,cuello de botella,medidas desfasadas,desbalanceo,tiempos muertos,compostura,retrabajo', 3, 'media', 'Activo', '2026-12-14 08:10:00'),
('Lesiones ergonómicas', 'Fatiga muscular, tendinitis y dolores lumbares o cervicales por movimientos repetitivos y posturas forzadas sostenidas durante todo el turno.', 'tendinitis,dolor lumbar,cervical,fatiga,ergonomia,postura,lesion', 6, 'alta', 'Activo', '2026-12-14 08:15:00'),
('Accidentes mecánicos leves', 'Pinchazos con agujas, cortes superficiales en el área de corte o acabado manual y atrapamientos por falta o mal uso de guardas de seguridad.', 'pinchazo,aguja,corte,atrapamiento,guardas,accidente', 6, 'alta', 'Activo', '2026-12-14 08:20:00'),
('Condiciones ambientales', 'Exposición continua a pelusa o microfibras textiles, ruido de maquinaria, calor o vapor en tintorería y planchado, e iluminación insuficiente en estaciones de inspección.', 'pelusa,microfibras,ruido,calor,vapor,iluminacion,poca luz,luz,polvo,inspeccion', 6, 'media', 'Activo', '2026-12-14 08:25:00'),
('Presión por metas y eficiencia', 'Dificultad para alcanzar cuotas diarias cuando cambian frecuentemente de estilo o modelo, o cuando ocurren paradas de máquina no imputables al operario.', 'cuotas,metas,eficiencia,estilo,modelo,curva de aprendizaje,paradas', 4, 'media', 'Activo', '2026-12-14 08:30:00'),
('Falta de orden y abastecimiento', 'Demoras en la entrega de avíos como etiquetas, botones e hilos, o desorden en pasillos y estaciones de trabajo.', 'avios,etiquetas,botones,hilos,desorden,pasillos,abastecimiento', 7, 'media', 'Activo', '2026-12-14 08:35:00'),
('Canales de reporte', 'La empresa cuenta con el Procedimiento de quejas y denuncias de Textil del Valle y con supervisiones de seguridad industrial fiscalizadas por Sunafil para canalizar reclamos operativos, laborales o de seguridad.', 'quejas,denuncias,reclamos,sunafil,seguridad industrial,reporte', 6, 'media', 'Activo', '2026-12-14 08:40:00');
