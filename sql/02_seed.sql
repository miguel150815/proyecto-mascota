-- =============================================================================
-- Datos de demostración
-- Contraseñas:
--   admin@elplacerdelamascota.com  →  Admin1234!
--   cliente@demo.com               →  Cliente1234!
--   elvis@elplacerdelamascota.com  →  Vet1234!
-- =============================================================================

USE el_placer_mascota;

SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO roles (id, nombre, descripcion) VALUES
    (1, 'admin', 'Administrador general de la clínica'),
    (2, 'especialista', 'Médico veterinario especialista'),
    (3, 'cliente', 'Tutor o responsable de una mascota');

INSERT INTO usuarios (id, rol_id, nombre, usuario, email, password_hash, telefono, activo) VALUES
    (1, 1, 'Administrador Principal', 'admin', 'admin@elplacerdelamascota.com',
     '$2y$10$cMB81BQauP3c2.9PlEfBJuk8ARTNJ9CLtOXT.MEVOe8LUlkShwewu', '0412-9607767', 1),
    (2, 2, 'M.V. Elvis Colmenares', 'elvis', 'elvis@elplacerdelamascota.com',
     '$2y$10$O8G/BNhFC5miHPt.PR8nMOoyGzB3lz4djAB8Zaxmt8r5/dIlxtA0a', '0414-1234567', 1),
    (3, 2, 'Dr. Marcos Valenzuela', 'marcos', 'marcos@elplacerdelamascota.com',
     '$2y$10$O8G/BNhFC5miHPt.PR8nMOoyGzB3lz4djAB8Zaxmt8r5/dIlxtA0a', '0414-2345678', 1),
    (4, 2, 'Dra. Gabriela Mendoza', 'gabriela', 'gabriela@elplacerdelamascota.com',
     '$2y$10$O8G/BNhFC5miHPt.PR8nMOoyGzB3lz4djAB8Zaxmt8r5/dIlxtA0a', '0414-3456789', 1),
    (5, 3, 'María González', 'maria', 'cliente@demo.com',
     '$2y$10$93npDPR64ex70WUxcaIoEeUBYugF7CKimwIl7A.tAUTUXdStVuinW', '0412-5501984', 1);

INSERT INTO tutores (id, usuario_id, cedula, direccion) VALUES
    (1, 5, 'V-18.456.789-0', 'Calle Los Álamos, Qta. Anaí, Baruta, Caracas');

INSERT INTO sedes (id, nombre, direccion, telefono) VALUES
    (1, 'Sede Baruta', 'Av. Principal de Piedra Azul, Calle Ricaurte Local 14-4', '0212-9441710'),
    (2, 'Sede La Trinidad', 'Av. Principal de La Trinidad, frente a Casa Ropa', '0212-9446388');

INSERT INTO especialistas (id, usuario_id, especialidad, biografia, foto_url, etiquetas, estado) VALUES
    (1, 2, 'Especialista en Oftalmología',
     'Experto en microcirugía de cataratas, patología corneal y diagnóstico avanzado con lámpara de hendidura y tonometría.',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuCcLOcRzsMoWklrF82jHXK9xoIu8DYmihcDrsxen64QXF_tI4EesC528Tyoa78Iq-k4kiHdzqLAFxEaqWypJMlx4l9dk9e7Uex4CNW1xG6NTg1V1ZmRsPHcaK-0waa_C4eiOgoHLG9x1mgS1FvB48KKG8hbAtViX2uFocxetVpcxzLRabO_elHs56h6GFTczyR1BLBFdfig0sbttB8Xukpa8qspMPS2y-EyymQcWvinTndm0Mg-y62p6g',
     'Fondo de Ojo,Microcirugía,Test Schimer',
     'disponible'),
    (2, 3, 'Neurología & Terapia Ozonizada',
     'Pionero en protocolos de ozonoterapia para recuperación motora y tratamiento de hernias discales caninas.',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuAmmzYkfNhY6GUk8SYVMlPYWnFoiT7A-KTSv4OmO5SUfEUjIW_hs2mq1XyGgybm7OMkHWb5EojCgFubaPmOHsb9Fv-zkZxkxcDPzu6a79zxtZ3MbQ4hsRNzr13kCQQR7P48DxNDI7-MaA5Hcmx6-uhOtxf0_kGZOiMdXuS1VIsEEBvUUPMaQHZ2s0wqKoB_Adk2VbufrOJR3xlpkrlcEjm5XLUrMoPjjOQOMsuzJcp2kGv1grzKpZZMRQ',
     'Rehabilitación,Ozonoterapia,Mielografías',
     'en_consulta'),
    (3, 4, 'Cirugía de Tejido Blando & Trauma',
     'Cirujana jefe con más de 12 años de trayectoria en intervenciones de tórax, abdomen y ortopedia correctiva.',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuBPcVyY9FZ1N5g9u19wQyM2DOK4qVJLjjIYgk0m9qZdJP9QIFLf6tmr7qGXk9EWoC15AHDpRBDBtubIaAcrKGyouOulIlmJG3keazAfOw-qAPyMbxLtTf4ksqnvKk_7-logd7s-L0c4Q4smPGgbNcOaMiiN0SlVZimH7T9OvPgIr-tTaPuKWwhkJEZ9b7-37RTvQSPQcI5x9drzSG2U4KyTH62nc7izBSTNtRWi_LdWFoHbAoh-kc7-Xw',
     'Osteosíntesis,Laparoscopía,Urgencias Quirúrgicas',
     'quirofano');

INSERT INTO mascotas (id, tutor_id, nombre, especie, raza, fecha_nacimiento, peso_kg, microchip, foto_url, sede_preferida_id) VALUES
    (1, 1, 'Toby', 'canino', 'Schnauzer Mini', '2022-05-10', 7.20, '9810-CHIP-001',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuBPcVyY9FZ1N5g9u19wQyM2DOK4qVJLjjIYgk0m9qZdJP9QIFLf6tmr7qGXk9EWoC15AHDpRBDBtubIaAcrKGyouOulIlmJG3keazAfOw-qAPyMbxLtTf4ksqnvKk_7-logd7s-L0c4Q4smPGgbNcOaMiiN0SlVZimH7T9OvPgIr-tTaPuKWwhkJEZ9b7-37RTvQSPQcI5x9drzSG2U4KyTH62nc7izBSTNtRWi_LdWFoHbAoh-kc7-Xw',
     1),
    (2, 1, 'Luna', 'felino', 'Siamés', '2023-02-14', 4.10, '985-110-338',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuDY4xf-szHXvMBRVYOtQetVKw-qfqesVm0K2oi8diUv0r9Ad0Gx1UmMzy2QwVOtADcsO0oiWEVUMgkfyooTiPvzERdqYSMtvsbDVU9lCUpzsNgMyoCFnOaCf3p4QG15fDjhhT5jV_DETCQN6RQhJP67JP8v5eR6o6Aj0ML0Zh6iuRAu4IqDlwA9O-qq-NgW67AyveEbiH-zXUsd-JuM8yV9XfYFWBzSm64kVKUZH5MQ',
     1);

INSERT INTO servicios (id, categoria, nombre, descripcion, etiqueta, badge, imagen_url, precio_usd, duracion_minutos, orden) VALUES
    (1, 'medico', 'Neurología & Ozonoterapia',
     'Diagnóstico de trastornos neurológicos y protocolos avanzados de oxigenación tisular para recuperación articular y neuromuscular.',
     'Alta Complejidad', 'Clínico',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuAmmzYkfNhY6GUk8SYVMlPYWnFoiT7A-KTSv4OmO5SUfEUjIW_hs2mq1XyGgybm7OMkHWb5EojCgFubaPmOHsb9Fv-zkZxkxcDPzu6a79zxtZ3MbQ4hsRNzr13kCQQR7P48DxNDI7-MaA5Hcmx6-uhOtxf0_kGZOiMdXuS1VIsEEBvUUPMaQHZ2s0wqKoB_Adk2VbufrOJR3xlpkrlcEjm5XLUrMoPjjOQOMsuzJcp2kGv1grzKpZZMRQ',
     70.00, 60, 1),
    (2, 'medico', 'Traumatología & Cirugía',
     'Manejo de fracturas, luxaciones y procedimientos quirúrgicos de tejido blando en quirófano esterilizado con monitoreo continuo.',
     'Quirúrgico', 'Especialidad',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuBPcVyY9FZ1N5g9u19wQyM2DOK4qVJLjjIYgk0m9qZdJP9QIFLf6tmr7qGXk9EWoC15AHDpRBDBtubIaAcrKGyouOulIlmJG3keazAfOw-qAPyMbxLtTf4ksqnvKk_7-logd7s-L0c4Q4smPGgbNcOaMiiN0SlVZimH7T9OvPgIr-tTaPuKWwhkJEZ9b7-37RTvQSPQcI5x9drzSG2U4KyTH62nc7izBSTNtRWi_LdWFoHbAoh-kc7-Xw',
     120.00, 90, 2),
    (3, 'medico', 'Oftalmología Clínica',
     'Medición de presión intraocular, pruebas de Schimer/Fluoresceína, lámpara de hendidura y fondo de ojo con especialista dedicado.',
     'Microscopía & Diagnóstico', 'Especialista',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuCcLOcRzsMoWklrF82jHXK9xoIu8DYmihcDrsxen64QXF_tI4EesC528Tyoa78Iq-k4kiHdzqLAFxEaqWypJMlx4l9dk9e7Uex4CNW1xG6NTg1V1ZmRsPHcaK-0waa_C4eiOgoHLG9x1mgS1FvB48KKG8hbAtViX2uFocxetVpcxzLRabO_elHs56h6GFTczyR1BLBFdfig0sbttB8Xukpa8qspMPS2y-EyymQcWvinTndm0Mg-y62p6g',
     55.00, 45, 3),
    (4, 'medico', 'Laboratorio & Medicina Interna',
     'Hematologías sistematizadas, perfiles bioquímicos de emergencia y planes completos de inmunización certificada.',
     'Resultados Inmediatos', 'Diagnóstico',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuAnU_9_3cSGFlCzMIeuAmxeSRjFcXSAUbnP2isIvJMowiTNJfUxgxkChmQ5_02gXiOOCMEewW8SW5cggG6-V31b5HL5B973xh2p-vII2w4qi7-nACCmS3SfRSlLCwaJDUdULIBsnfGAtRWdBoA_xRrg7QqZ6T6kfso0u1l8BnCRwPf_1k707tq9M2LBvoBuABkrXgXZkWswvH5SnsT_qDSFtQL--5y8y0FwabX9fjLcJqDuqKtpQNA_XA',
     40.00, 30, 4),
    (5, 'medico', 'Ecografía & Diagnóstico',
     'Evaluación ecográfica abdominal y cardíaca de alta resolución para un diagnóstico rápido y sin estrés para tu mascota.',
     'No Invasivo', 'Imagen',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuCgBD8tZdJttdbr1X9_qmjdGFKwBcI8KydG_WZHxh1osGMOtrLwxG7OqXq1svjsKxDS3iBYMukNLsqc9WpddZ8c1xz-UAjANiUM4MLkzLPAgCQPo5dOIsXxcWHIwaA5uNjqwLxhsfZT4uodabv1jAaKeoDoltG1vgaO3pUM3rb7IoeHgGCFi0iwGUdQcifkJ3eVGSeUDMoE-DJNg5AS7jWPtCUrcqX0F4oJht67hVJum8HGYBCz7xMLOA',
     65.00, 45, 5),
    (6, 'medico', 'Oncología & Cardiología',
     'Tratamientos oncológicos humanizados, protocolos de quimioterapia y control cardiológico preventivo en perros y gatos.',
     'Terapéutica', 'Consulta',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuCBtXcIq_-iec4-zHHPuhlBC0S__4x1AD8AURlZVXrUrTlmKaaeVUnxqPpAEw279m0rtwfyLLE6qYd7c1UNZtephcXRyQpj9zHW_Ptz14FVrCNJxYu3vHDho9r4veJvRBBclk98KjJebmUpHGFxEBivW_x2Ak-Hikt5vKxSXzHP2qPqefQS8j9MgcVMeIZQMQtuGqEj3H5fsoLrbNo5AjCKeevgW332Ubklcl5ywQnrd7CF3LmxjHvskA',
     80.00, 60, 6),
    (7, 'estetico', 'Odontología & Profilaxis',
     'Profilaxis dental por ultrasonido, remoción de sarro subgingival y pulido para prevenir cardiopatías y enfermedad periodontal.',
     'Salud & Aliento Fresco', 'Preventivo',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuCkhibvjsAXmVapfIJBQgSdxa3Blw2qI_mSplYUkhNvV0zDxhbv75UAtY0rDnuNe9pvIn_5JApQdUcc32tNmY3ndooCo6BLWgiV16WJanjD4-sfEZaK2i7PEy0ney9Q0RrCIxtv_-_o_XMJkUQMzjs1mP_BTXLmtpiZZ_KTEhz4TEF55BLtnS_JHRM7I8XGFFObPuhD6ynTpinMq38p2wTcKa3F0MUoB720FHGBasZhk9akcQ_KPz6wMg',
     50.00, 45, 7),
    (8, 'estetico', 'Baños Medicados & Estética Canina',
     'Cortes de raza profesionales, desenredado sin maltrato y baños formulados por dermatólogos para tratar alergias y prurito.',
     'Cuidado Dermatológico', 'Estética',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuAsBpQs-eDW4HKkZdxNkgN4VmRJTVxWwBsrZ4xyNw-y_HKPfP6S5Vgr-UdNrG0QpL1-4GmoKnOxm24ot_ZLoOiA2uOH6Fqpd6zlW5wmbXADTM3x8HOeNqvAyGWdJYfDY3M_iYPgbhyJIDuA4LmJ8JnIBd_0TEQLw2mkqmH43eHCIZFLg82l25T_JY9VJi1LWUDnojLDOIJJIF_8b1JIKGEbHPWTOO5d5fBBhVlBP5e2_HzZvqpVyOhW_Q',
     35.00, 60, 8),
    (9, 'estetico', 'Desparasitación & Certificación',
     'Control antiparasitario interno y externo, implantación de microchip y expedición oficial de certificados de salud para viajes.',
     'Salud Preventiva', 'Documentación',
     'https://lh3.googleusercontent.com/aida-public/AB6AXuAnU_9_3cSGFlCzMIeuAmxeSRjFcXSAUbnP2isIvJMowiTNJfUxgxkChmQ5_02gXiOOCMEewW8SW5cggG6-V31b5HL5B973xh2p-vII2w4qi7-nACCmS3SfRSlLCwaJDUdULIBsnfGAtRWdBoA_xRrg7QqZ6T6kfso0u1l8BnCRwPf_1k707tq9M2LBvoBuABkrXgXZkWswvH5SnsT_qDSFtQL--5y8y0FwabX9fjLcJqDuqKtpQNA_XA',
     30.00, 30, 9);

INSERT INTO vacunas (id, nombre, especie, fabricante, intervalo_dias) VALUES
    (1, 'Séxtuple Canina (DHPPi+L)', 'canino', 'Zoetis', 365),
    (2, 'Antirrábica', 'todas', 'Boehringer Ingelheim', 365),
    (3, 'Triple Felina + FeLV', 'felino', 'MSD Animal Health', 365),
    (4, 'Bordetella', 'canino', 'Zoetis', 365),
    (5, 'Desparasitación integral', 'todas', 'Elanco', 180);

INSERT INTO lotes_biologicos (id, vacuna_id, codigo, dosis_disponibles, fecha_vencimiento) VALUES
    (1, 1, 'DHPPi-2601', 84, DATE_ADD(CURDATE(), INTERVAL 240 DAY)),
    (2, 2, 'RAB-2602', 52, DATE_ADD(CURDATE(), INTERVAL 300 DAY)),
    (3, 3, 'TRI-2603', 36, DATE_ADD(CURDATE(), INTERVAL 180 DAY)),
    (4, 4, 'BOR-2604', 10, DATE_ADD(CURDATE(), INTERVAL 120 DAY));

INSERT INTO citas (id, mascota_id, especialista_id, servicio_id, sede_id, fecha_hora, duracion_minutos, estado, motivo, creada_por_usuario_id) VALUES
    (1, 1, 3, 2, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY) + INTERVAL 10 HOUR + INTERVAL 30 MINUTE, 90, 'confirmada', 'Control post-quirúrgico', 5),
    (2, 2, 1, 3, 1, DATE_ADD(CURDATE(), INTERVAL 5 DAY) + INTERVAL 14 HOUR, 45, 'pendiente', 'Evaluación oftalmológica', 5),
    (3, 1, 2, 1, 2, DATE_ADD(CURDATE(), INTERVAL 12 DAY) + INTERVAL 9 HOUR, 60, 'pendiente', 'Seguimiento neurológico', 5),
    (4, 2, 1, 4, 1, CURDATE() + INTERVAL 11 HOUR + INTERVAL 30 MINUTE, 30, 'confirmada', 'Perfil sanguíneo anual', 1),
    (5, 1, 3, 2, 1, CURDATE() + INTERVAL 15 HOUR, 90, 'pendiente', 'Revisión de sutura', 1),
    (6, 1, 3, 2, 1, DATE_SUB(CURDATE(), INTERVAL 30 DAY) + INTERVAL 10 HOUR, 90, 'completada', 'Revisión post-operatoria', 1);

INSERT INTO vacunaciones (id, mascota_id, vacuna_id, especialista_id, lote_id, dosis, fecha_aplicacion, proximo_refuerzo, certificado_codigo, estado, notas) VALUES
    (1, 1, 1, 3, 1, 'Refuerzo anual', DATE_SUB(CURDATE(), INTERVAL 300 DAY), DATE_ADD(CURDATE(), INTERVAL 65 DAY), 'VAC-2026-0001', 'aplicada', 'Sin reacciones adversas'),
    (2, 1, 2, 3, 2, 'Dosis única', DATE_SUB(CURDATE(), INTERVAL 200 DAY), DATE_ADD(CURDATE(), INTERVAL 165 DAY), 'VAC-2026-0002', 'aplicada', 'Certificado emitido'),
    (3, 2, 3, 1, 3, 'Refuerzo anual', DATE_SUB(CURDATE(), INTERVAL 350 DAY), DATE_ADD(CURDATE(), INTERVAL 15 DAY), 'VAC-2026-0003', 'aplicada', 'Refuerzo próximo'),
    (4, 2, 2, 1, 2, 'Dosis única', DATE_SUB(CURDATE(), INTERVAL 180 DAY), DATE_ADD(CURDATE(), INTERVAL 185 DAY), 'VAC-2026-0004', 'aplicada', 'Sin novedades'),
    (5, 1, 5, 3, NULL, 'Trimestral', DATE_SUB(CURDATE(), INTERVAL 90 DAY), DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'VAC-2026-0005', 'aplicada', 'Control antiparasitario');

INSERT INTO auditoria (usuario_id, accion, entidad, entidad_id, ip, user_agent) VALUES
    (1, 'seed', 'sistema', NULL, '127.0.0.1', 'Seeder SQL'),
    (5, 'login', 'usuarios', 5, '127.0.0.1', 'Seeder SQL');

COMMIT;
