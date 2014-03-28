-- View: citas_lista

-- DROP VIEW citas_lista;

CREATE OR REPLACE VIEW citas_lista AS 
 SELECT a.id, a.especialista, a.paciente, a.historia, a.referido, a.fecha, a.motivo, a.turno, a.status, a.observaciones, (b.nombre::text || ' '::text) || b.apellido::text AS especialista_nombre, (f.nombre::text || ' '::text) || f.apellido::text AS paciente_nombre, c.nombre AS especialidad_nombre, d.nombre AS motivo_nombre, e.nombre AS status_nombre, f.telefono1, f.telefono2, g.nombre AS referido_nombre
   FROM citas a
   JOIN usuarios b ON a.especialista = b.id
   JOIN especialidades c ON b.especialidad = c.id
   JOIN motivos_citas d ON a.motivo = d.id
   JOIN status_citas e ON a.status = e.id
   JOIN pacientes f ON a.paciente = f.id
   LEFT JOIN referentes g ON a.referido = g.id;

ALTER TABLE citas_lista
  OWNER TO desarrollo;

-- View: citas_lista2

-- DROP VIEW citas_lista2;

CREATE OR REPLACE VIEW citas_lista2 AS 
 SELECT a.id, a.especialista, a.paciente, a.historia, a.referido, a.fecha, a.motivo, a.turno, a.status, a.observaciones, (b.nombre::text || ' '::text) || b.apellido::text AS especialista_nombre, (f.nombre::text || ' '::text) || f.apellido::text AS paciente_nombre, c.nombre AS especialidad_nombre, d.nombre AS motivo_nombre, e.nombre AS status_nombre, f.telefono1, f.telefono2, g.nombre AS referido_nombre, array_to_string(ARRAY( SELECT (z.nombre::text || ' '::text) || z.apellido::text
           FROM citas x
      JOIN usuarios z ON z.id = x.especialista
   JOIN especialidades w ON z.especialidad = w.id
  WHERE a.fecha = x.fecha AND a.paciente = x.paciente AND a.id <> x.id AND x.status = 2), ', '::text) AS consulta_con
   FROM citas a
   JOIN usuarios b ON a.especialista = b.id
   JOIN especialidades c ON b.especialidad = c.id
   JOIN motivos_citas d ON a.motivo = d.id
   JOIN status_citas e ON a.status = e.id
   JOIN pacientes f ON a.paciente = f.id
   LEFT JOIN referentes g ON a.referido = g.id;

ALTER TABLE citas_lista2
  OWNER TO desarrollo;

-- View: citas_lista3

-- DROP VIEW citas_lista3;

CREATE OR REPLACE VIEW citas_lista3 AS 
 SELECT a.id, a.especialista, a.paciente, a.historia, a.referido, a.fecha, a.motivo, a.turno, a.status, a.observaciones, (b.nombre::text || ' '::text) || b.apellido::text AS especialista_nombre, (f.nombre::text || ' '::text) || f.apellido::text AS paciente_nombre, c.nombre AS especialidad_nombre, d.nombre AS motivo_nombre, e.nombre AS status_nombre, f.telefono1, f.telefono2, g.nombre AS referido_nombre, array_to_string(ARRAY( SELECT (z.nombre::text || ' '::text) || z.apellido::text
           FROM citas x
      JOIN usuarios z ON z.id = x.especialista
   JOIN especialidades w ON z.especialidad = w.id
  WHERE a.fecha = x.fecha AND a.paciente = x.paciente AND a.id <> x.id AND x.status = 2), ', '::text) AS consulta_con, array_to_string(ARRAY( SELECT z1.nombre
           FROM pacientes_diagnosticos x1
      JOIN diagnosticos z1 ON z1.id = x1.diagnostico
     WHERE a.paciente = x1.paciente), ', '::text) AS diagnostico
   FROM citas a
   JOIN usuarios b ON a.especialista = b.id
   JOIN especialidades c ON b.especialidad = c.id
   JOIN motivos_citas d ON a.motivo = d.id
   JOIN status_citas e ON a.status = e.id
   JOIN pacientes f ON a.paciente = f.id
   LEFT JOIN referentes g ON a.referido = g.id;

ALTER TABLE citas_lista3
  OWNER TO desarrollo;

-- View: citas_pacientes

-- DROP VIEW citas_pacientes;

CREATE OR REPLACE VIEW citas_pacientes AS 
 SELECT a.id, a.especialista, a.paciente, a.historia, a.referido, a.fecha, a.motivo, a.turno, a.status, a.observaciones, (b.nombre::text || ' '::text) || b.apellido::text AS especialista_nombre, (f.nombre::text || ' '::text) || f.apellido::text AS paciente_nombre, c.nombre AS especialidad_nombre, d.nombre AS motivo_nombre, e.nombre AS status_nombre, f.telefono1, f.telefono2, g.nombre AS referido_nombre, array_to_string(ARRAY( SELECT ((((z1.nombre::text || ' '::text) || z1.apellido::text) || '('::text) || w1.nombre::text) || ')'::text
           FROM citas x1
      JOIN usuarios z1 ON z1.id = x1.especialista
   JOIN especialidades w1 ON z1.especialidad = w1.id
  WHERE a.fecha = x1.fecha AND a.paciente = x1.paciente AND a.id <> x1.id), ', '::text) AS otras_citas, array_to_string(ARRAY( SELECT (z.nombre::text || ' '::text) || z.apellido::text
           FROM citas x
      JOIN usuarios z ON z.id = x.especialista
   JOIN especialidades w ON z.especialidad = w.id
  WHERE a.fecha = x.fecha AND a.paciente = x.paciente AND a.id <> x.id AND x.status = 2), ', '::text) AS consulta_con
   FROM citas a
   JOIN usuarios b ON a.especialista = b.id
   JOIN especialidades c ON b.especialidad = c.id
   JOIN motivos_citas d ON a.motivo = d.id
   JOIN status_citas e ON a.status = e.id
   JOIN pacientes f ON a.paciente = f.id
   LEFT JOIN referentes g ON a.referido = g.id;

ALTER TABLE citas_pacientes
  OWNER TO desarrollo;

-- View: pacientes_diagnosticos_lista

-- DROP VIEW pacientes_diagnosticos_lista;

CREATE OR REPLACE VIEW pacientes_diagnosticos_lista AS 
 SELECT a.paciente, a.diagnostico, b.nombre AS diagnostico_nombre
   FROM pacientes_diagnosticos a
   JOIN diagnosticos b ON a.diagnostico = b.id;

ALTER TABLE pacientes_diagnosticos_lista
  OWNER TO desarrollo;

-- View: pacientes_especialidades_lista

-- DROP VIEW pacientes_especialidades_lista;

CREATE OR REPLACE VIEW pacientes_especialidades_lista AS 
 SELECT a.paciente, a.especialidad, a.status, b.nombre AS especialidad_nombre, c.nombre AS status_nombre
   FROM pacientes_especialidades a
   JOIN especialidades b ON a.especialidad = b.id
   JOIN status_especialidades c ON a.status = c.id;

ALTER TABLE pacientes_especialidades_lista
  OWNER TO desarrollo;

-- View: pacientes_info

-- DROP VIEW pacientes_info;

CREATE OR REPLACE VIEW pacientes_info AS 
 SELECT a.id, a.historia, a.nombre, a.apellido, c.nombre AS sexo_nombre, a.fecha_nacimiento, replace(replace(replace(replace(age(a.fecha_nacimiento::timestamp with time zone)::text, 'year'::text, 'año'::text), 'mons'::text, 'meses'::text), 'day'::text, 'día'::text), 'mon'::text, 'mes'::text) AS edad, a.lugar_nacimiento, a.direccion, d.nombre AS estado, e.nombre AS municipio, f.nombre AS parroquia, a.telefono1, a.telefono2, a.observaciones, a.fecha_ingreso, b.nombre AS referido_nombre, g.nombre AS status
   FROM pacientes a
   LEFT JOIN referentes b ON a.referido = b.id
   JOIN sexos c ON a.sexo = c.id
   LEFT JOIN estados d ON a.estado = d.id
   LEFT JOIN municipios e ON a.estado = e.estado AND a.municipio = e.id
   LEFT JOIN parroquias f ON a.estado = f.estado AND a.municipio = f.municipio AND a.parroquia = f.id
   JOIN status_pacientes g ON a.status = g.id;

ALTER TABLE pacientes_info
  OWNER TO desarrollo;

-- View: pacientes_lista

-- DROP VIEW pacientes_lista;

CREATE OR REPLACE VIEW pacientes_lista AS 
 SELECT a.id, a.historia, a.nombre, a.apellido, a.telefono1, a.telefono2, a.status, b.nombre AS referido_nombre, c.nombre AS status_nombre, a.fecha_nacimiento
   FROM pacientes a
   LEFT JOIN referentes b ON a.referido = b.id
   LEFT JOIN status_pacientes c ON a.status = c.id;

ALTER TABLE pacientes_lista
  OWNER TO desarrollo;

-- View: usuarios_lista

-- DROP VIEW usuarios_lista;

CREATE OR REPLACE VIEW usuarios_lista AS 
 SELECT a.id, a.cedula, a.nombre, a.apellido, a.correo, a.clave, a.grupo_usuario, a.especialidad, a.status, a.fh_registro, b.nombre AS grupo_usuario_nombre, c.nombre AS especialidad_nombre, d.nombre AS status_nombre
   FROM usuarios a
   LEFT JOIN grupos_usuarios b ON a.grupo_usuario = b.id
   LEFT JOIN especialidades c ON a.especialidad = c.id
   LEFT JOIN status_usuarios d ON a.status = d.id;

ALTER TABLE usuarios_lista
  OWNER TO desarrollo;


