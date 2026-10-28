<?php
declare(strict_types=1);

/**
 * Contenido editorial de respaldo de la landing.
 *
 * La aplicación intenta primero MySQL (servicios y especialistas); estos
 * arreglos se usan si la base de datos no está disponible.
 */

return [
    'brand' => [
        'name' => 'Salud Veterinaria',
        'subtitle' => 'El Placer de la Mascota',
        'logo' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCCJCbZM9tU1VNQJtIXENGcGqpPXxJ79C-39Aqh2HT0LGF_4hbae-i2CzHcS1yjeXzDgOKGE72YAgBgP0CHCp-9xV3d2Autkhomrni0bYyjWbxkNnKR6zbaxNWvzlal39eDfb0C_kT3ffT2_uDwnboolWAVl01WTd0aeJyOnAYiTwXXDAZcdyTgmvcRanvgiDl9i43ExlR5m6dXLSBM1Egl24HLR6TQIaMKEW0ZY4i1gFF4GRH5z2uccg',
    ],

    'contact' => [
        'emergency_phone' => '0412-9607767',
        'emergency_phone_alt' => '0212-9441710',
        'emergency_phone_link' => '+584129607767',
        'baruta_phone' => '0212-9441710',
        'trinidad_phone' => '0212-9446388',
        'schedule' => 'Atención Médica de Lunes a Domingo',
        'instagram' => '@elplacerdelamascota',
        'specialties_instagram' => '@centro_especialidadesvet',
        'rif' => 'J-40426149-4',
        'sedes' => [
            [
                'name' => 'Sede Baruta',
                'address' => 'Av. Principal de Piedra Azul, Calle Ricaurte Local 14-4 (Al lado de la estación de servicio)',
            ],
            [
                'name' => 'Sede La Trinidad',
                'address' => 'Av. Principal de La Trinidad, frente a Casa Ropa.',
            ],
        ],
    ],

    'navigation' => [
        ['label' => 'Servicios Médicos', 'href' => '#servicios-medicos'],
        ['label' => 'Área Estética', 'href' => '#servicios-esteticos'],
        ['label' => 'Especialistas', 'href' => '#equipo-medico'],
        ['label' => 'Sedes & Contacto', 'href' => '#sedes'],
    ],

    'hero' => [
        'badge' => 'Clínica & Centro de Especialidades',
        'title' => 'Cuidado médico experto y de vanguardia para tu',
        'title_highlight' => 'mejor amigo',
        'description' => 'Cuando cada segundo cuenta, nuestro equipo clínico multidisciplinario está preparado para cuidarlo. Medicina interna, quirófano de alta complejidad, diagnóstico automatizado y estética profesional en un solo lugar.',
        'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBDB4PUmEOjtfXdZTfncn-pyRaB4nCjALxbD_jIyZ5JYlMeWBIHlw3zRBVIF0ZbRfEslAUOhTKfIHdWo9jQmakcqBMYCI4NWCiiXLBYKHOkhrZ30LHcIeNufnPqjxYwqqQQPp0XhMJhauwzQYRFghKVQt9Z7x0CcvVSH3WX_khLNTr6h8GD1Dpa_h0y6Rr7PUYTw38PAz0gVcOLnE636pVsqUdHAMx4lmwhdMmwykEISeFxQzeJ0j5gBw',
        'metrics' => [
            ['value' => '24/7', 'label' => 'Urgencias Activas'],
            ['value' => '+14', 'label' => 'Especialidades'],
            ['value' => '2', 'label' => 'Sedes Integradas'],
        ],
    ],

    'service_groups' => [
        [
            'id' => 'servicios-medicos',
            'icon' => '🩺',
            'title' => 'Área Médica y Especialidades',
            'items' => [
                [
                    'title' => 'Neurología & Ozonoterapia',
                    'tag' => 'Alta Complejidad',
                    'badge' => 'Clínico',
                    'badge_variant' => 'brand',
                    'link_label' => 'Solicitar evaluación',
                    'description' => 'Diagnóstico de trastornos neurológicos y protocolos avanzados de oxigenación tisular para recuperación articular y neuromuscular.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAmmzYkfNhY6GUk8SYVMlPYWnFoiT7A-KTSv4OmO5SUfEUjIW_hs2mq1XyGgybm7OMkHWb5EojCgFubaPmOHsb9Fv-zkZxkxcDPzu6a79zxtZ3MbQ4hsRNzr13kCQQR7P48DxNDI7-MaA5Hcmx6-uhOtxf0_kGZOiMdXuS1VIsEEBvUUPMaQHZ2s0wqKoB_Adk2VbufrOJR3xlpkrlcEjm5XLUrMoPjjOQOMsuzJcp2kGv1grzKpZZMRQ',
                    'alt' => 'Neurología y Terapia de Ozono',
                ],
                [
                    'title' => 'Traumatología & Cirugía',
                    'tag' => 'Quirúrgico',
                    'badge' => 'Especialidad',
                    'badge_variant' => 'brand',
                    'link_label' => 'Consultar cirujano',
                    'description' => 'Manejo de fracturas, luxaciones y procedimientos quirúrgicos de tejido blando en quirófano esterilizado con monitoreo continuo.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBPcVyY9FZ1N5g9u19wQyM2DOK4qVJLjjIYgk0m9qZdJP9QIFLf6tmr7qGXk9EWoC15AHDpRBDBtubIaAcrKGyouOulIlmJG3keazAfOw-qAPyMbxLtTf4ksqnvKk_7-logd7s-L0c4Q4smPGgbNcOaMiiN0SlVZimH7T9OvPgIr-tTaPuKWwhkJEZ9b7-37RTvQSPQcI5x9drzSG2U4KyTH62nc7izBSTNtRWi_LdWFoHbAoh-kc7-Xw',
                    'alt' => 'Traumatología y Cirugía',
                ],
                [
                    'title' => 'Oftalmología Clínica',
                    'tag' => 'Microscopía & Diagnóstico',
                    'badge' => 'Especialista',
                    'badge_variant' => 'brand',
                    'link_label' => 'Agendar examen',
                    'description' => 'Medición de presión intraocular, pruebas de Schimer/Fluoresceína, lámpara de hendidura y fondo de ojo con especialista dedicado.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCcLOcRzsMoWklrF82jHXK9xoIu8DYmihcDrsxen64QXF_tI4EesC528Tyoa78Iq-k4kiHdzqLAFxEaqWypJMlx4l9dk9e7Uex4CNW1xG6NTg1V1ZmRsPHcaK-0waa_C4eiOgoHLG9x1mgS1FvB48KKG8hbAtViX2uFocxetVpcxzLRabO_elHs56h6GFTczyR1BLBFdfig0sbttB8Xukpa8qspMPS2y-EyymQcWvinTndm0Mg-y62p6g',
                    'alt' => 'Oftalmología Veterinaria',
                ],
                [
                    'title' => 'Laboratorio & Medicina Interna',
                    'tag' => 'Resultados Inmediatos',
                    'badge' => 'Diagnóstico',
                    'badge_variant' => 'brand',
                    'link_label' => 'Ver pruebas',
                    'description' => 'Hematologías sistematizadas, perfiles bioquímicos de emergencia y planes completos de inmunización certificada.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAnU_9_3cSGFlCzMIeuAmxeSRjFcXSAUbnP2isIvJMowiTNJfUxgxkChmQ5_02gXiOOCMEewW8SW5cggG6-V31b5HL5B973xh2p-vII2w4qi7-nACCmS3SfRSlLCwaJDUdULIBsnfGAtRWdBoA_xRrg7QqZ6T6kfso0u1l8BnCRwPf_1k707tq9M2LBvoBuABkrXgXZkWswvH5SnsT_qDSFtQL--5y8y0FwabX9fjLcJqDuqKtpQNA_XA',
                    'alt' => 'Laboratorio Automatizado y Vacunación',
                ],
                [
                    'title' => 'Ecografía & Diagnóstico',
                    'tag' => 'No Invasivo',
                    'badge' => 'Imagen',
                    'badge_variant' => 'brand',
                    'link_label' => 'Agendar turno',
                    'description' => 'Evaluación ecográfica abdominal y cardíaca de alta resolución para un diagnóstico rápido y sin estrés para tu mascota.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCgBD8tZdJttdbr1X9_qmjdGFKwBcI8KydG_WZHxh1osGMOtrLwxG7OqXq1svjsKxDS3iBYMukNLsqc9WpddZ8c1xz-UAjANiUM4MLkzLPAgCQPo5dOIsXxcWHIwaA5uNjqwLxhsfZT4uodabv1jAaKeoDoltG1vgaO3pUM3rb7IoeHgGCFi0iwGUdQcifkJ3eVGSeUDMoE-DJNg5AS7jWPtCUrcqX0F4oJht67hVJum8HGYBCz7xMLOA',
                    'alt' => 'Ecografía y Diagnóstico',
                ],
                [
                    'title' => 'Oncología & Cardiología',
                    'tag' => 'Terapéutica',
                    'badge' => 'Consulta',
                    'badge_variant' => 'brand',
                    'link_label' => 'Más información',
                    'description' => 'Tratamientos oncológicos humanizados, protocolos de quimioterapia y control cardiológico preventivo en perros y gatos.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCBtXcIq_-iec4-zHHPuhlBC0S__4x1AD8AURlZVXrUrTlmKaaeVUnxqPpAEw279m0rtwfyLLE6qYd7c1UNZtephcXRyQpj9zHW_Ptz14FVrCNJxYu3vHDho9r4veJvRBBclk98KjJebmUpHGFxEBivW_x2Ak-Hikt5vKxSXzHP2qPqefQS8j9MgcVMeIZQMQtuGqEj3H5fsoLrbNo5AjCKeevgW332Ubklcl5ywQnrd7CF3LmxjHvskA',
                    'alt' => 'Oncología y Cardiología',
                ],
            ],
        ],
        [
            'id' => 'servicios-esteticos',
            'icon' => '✂️',
            'title' => 'Área Estética & Bienestar',
            'items' => [
                [
                    'title' => 'Odontología & Profilaxis',
                    'tag' => 'Salud & Aliento Fresco',
                    'badge' => 'Preventivo',
                    'badge_variant' => 'accent',
                    'link_label' => 'Apartar sesión',
                    'description' => 'Profilaxis dental por ultrasonido, remoción de sarro subgingival y pulido para prevenir cardiopatías y enfermedad periodontal.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCkhibvjsAXmVapfIJBQgSdxa3Blw2qI_mSplYUkhNvV0zDxhbv75UAtY0rDnuNe9pvIn_5JApQdUcc32tNmY3ndooCo6BLWgiV16WJanjD4-sfEZaK2i7PEy0ney9Q0RrCIxtv_-_o_XMJkUQMzjs1mP_BTXLmtpiZZ_KTEhz4TEF55BLtnS_JHRM7I8XGFFObPuhD6ynTpinMq38p2wTcKa3F0MUoB720FHGBasZhk9akcQ_KPz6wMg',
                    'alt' => 'Odontología y Limpieza Dental',
                ],
                [
                    'title' => 'Baños Medicados & Estética Canina',
                    'tag' => 'Cuidado Dermatológico',
                    'badge' => 'Estética',
                    'badge_variant' => 'accent',
                    'link_label' => 'Reservar peluquería',
                    'description' => 'Cortes de raza profesionales, desenredado sin maltrato y baños formulados por dermatólogos para tratar alergias y prurito.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAsBpQs-eDW4HKkZdxNkgN4VmRJTVxWwBsrZ4xyNw-y_HKPfP6S5Vgr-UdNrG0QpL1-4GmoKnOxm24ot_ZLoOiA2uOH6Fqpd6zlW5wmbXADTM3x8HOeNqvAyGWdJYfDY3M_iYPgbhyJIDuA4LmJ8JnIBd_0TEQLw2mkqmH43eHCIZFLg82l25T_JY9VJi1LWUDnojLDOIJJIF_8b1JIKGEbHPWTOO5d5fBBhVlBP5e2_HzZvqpVyOhW_Q',
                    'alt' => 'Baños y Estética',
                ],
                [
                    'title' => 'Desparasitación & Certificación',
                    'tag' => 'Salud Preventiva',
                    'badge' => 'Documentación',
                    'badge_variant' => 'accent',
                    'link_label' => 'Solicitar certificado',
                    'description' => 'Control antiparasitario interno y externo, implantación de microchip y expedición oficial de certificados de salud para viajes.',
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAnU_9_3cSGFlCzMIeuAmxeSRjFcXSAUbnP2isIvJMowiTNJfUxgxkChmQ5_02gXiOOCMEewW8SW5cggG6-V31b5HL5B973xh2p-vII2w4qi7-nACCmS3SfRSlLCwaJDUdULIBsnfGAtRWdBoA_xRrg7QqZ6T6kfso0u1l8BnCRwPf_1k707tq9M2LBvoBuABkrXgXZkWswvH5SnsT_qDSFtQL--5y8y0FwabX9fjLcJqDuqKtpQNA_XA',
                    'alt' => 'Certificados de Salud',
                ],
            ],
        ],
    ],

    'doctors' => [
        [
            'name' => 'M.V. Elvis Colmenares',
            'specialty' => 'Especialista en Oftalmología',
            'description' => 'Experto en microcirugía de cataratas, patología corneal y diagnóstico avanzado con lámpara de hendidura y tonometría.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCcLOcRzsMoWklrF82jHXK9xoIu8DYmihcDrsxen64QXF_tI4EesC528Tyoa78Iq-k4kiHdzqLAFxEaqWypJMlx4l9dk9e7Uex4CNW1xG6NTg1V1ZmRsPHcaK-0waa_C4eiOgoHLG9x1mgS1FvB48KKG8hbAtViX2uFocxetVpcxzLRabO_elHs56h6GFTczyR1BLBFdfig0sbttB8Xukpa8qspMPS2y-EyymQcWvinTndm0Mg-y62p6g',
            'tags' => ['Fondo de Ojo', 'Microcirugía', 'Test Schimer'],
            'status' => 'Disponible para citas',
        ],
        [
            'name' => 'Dr. Marcos Valenzuela',
            'specialty' => 'Neurología & Terapia Ozonizada',
            'description' => 'Pionero en protocolos de ozonoterapia para recuperación motora y tratamiento de hernias discales caninas.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAmmzYkfNhY6GUk8SYVMlPYWnFoiT7A-KTSv4OmO5SUfEUjIW_hs2mq1XyGgybm7OMkHWb5EojCgFubaPmOHsb9Fv-zkZxkxcDPzu6a79zxtZ3MbQ4hsRNzr13kCQQR7P48DxNDI7-MaA5Hcmx6-uhOtxf0_kGZOiMdXuS1VIsEEBvUUPMaQHZ2s0wqKoB_Adk2VbufrOJR3xlpkrlcEjm5XLUrMoPjjOQOMsuzJcp2kGv1grzKpZZMRQ',
            'tags' => ['Rehabilitación', 'Ozonoterapia', 'Mielografías'],
            'status' => 'En consulta',
        ],
        [
            'name' => 'Dra. Gabriela Mendoza',
            'specialty' => 'Cirugía de Tejido Blando & Trauma',
            'description' => 'Cirujana jefe con más de 12 años de trayectoria en intervenciones de tórax, abdomen y ortopedia correctiva.',
            'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBPcVyY9FZ1N5g9u19wQyM2DOK4qVJLjjIYgk0m9qZdJP9QIFLf6tmr7qGXk9EWoC15AHDpRBDBtubIaAcrKGyouOulIlmJG3keazAfOw-qAPyMbxLtTf4ksqnvKk_7-logd7s-L0c4Q4smPGgbNcOaMiiN0SlVZimH7T9OvPgIr-tTaPuKWwhkJEZ9b7-37RTvQSPQcI5x9drzSG2U4KyTH62nc7izBSTNtRWi_LdWFoHbAoh-kc7-Xw',
            'tags' => ['Osteosíntesis', 'Laparoscopía', 'Urgencias Quirúrgicas'],
            'status' => 'Quirófano activo',
        ],
    ],
];
