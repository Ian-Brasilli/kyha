
drop database if exists kya; 
CREATE DATABASE IF NOT EXISTS kya;
use kya;

create table comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comentario VARCHAR(180) NOT NULL,
    fecha_creacion date NOT NULL,
    calificacion int (1) not null
    );

create view mostrar 
as select comentario,calificacion from comentarios where calificacion > 4 order by calificacion desc;

select * from mostrar;

-- Tabla para respaldar comentarios eliminados o modificados
CREATE TABLE IF NOT EXISTS respaldo_comentarios (
    id INT,
    comentario VARCHAR(180) NOT NULL,
    calificacion INT(1) NOT NULL,
    fecha_eliminacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tipo_accion VARCHAR(20) DEFAULT 'ELIMINADO',
    id_usuario VARCHAR(50) DEFAULT 'SISTEMA'
);

DELIMITER //

CREATE FUNCTION eliminar_comentario(
    p_id INT,
    p_usuario VARCHAR(50)
) 
RETURNS VARCHAR(100)
DETERMINISTIC
BEGIN
    DECLARE v_existe INT;
    DECLARE v_calificacion INT;
    DECLARE v_resultado VARCHAR(100);
    
    -- Verificar si el comentario existe
    SELECT COUNT(*), calificacion INTO v_existe, v_calificacion
    FROM comentarios 
    WHERE id = p_id;
    
    -- Si no existe, retornar mensaje de error
    IF v_existe = 0 THEN
        RETURN 'ERROR: Comentario no encontrado';
    END IF;
    
    
    -- Eliminar el comentario (el trigger hará el respaldo automático)
    DELETE FROM comentarios WHERE id = p_id;
    
    -- Verificar si se eliminó correctamente
    IF ROW_COUNT() > 0 THEN
        SET v_resultado = CONCAT('OK: Comentario ', p_id, ' eliminado por ', p_usuario);
    ELSE
        SET v_resultado = 'ERROR: No se pudo eliminar el comentario';
    END IF;
    
    RETURN v_resultado;
END//

DELIMITER ;

-- Trigger que se activa ANTES de eliminar un comentario
DELIMITER //

CREATE TRIGGER respaldo_comentarios_before_delete
BEFORE DELETE ON comentarios
FOR EACH ROW
BEGIN
    -- Inserta el registro eliminado en la tabla de respaldo
    INSERT INTO respaldo_comentarios (
        id, 
        comentario, 
        calificacion, 
        fecha_eliminacion, 
        tipo_accion
    ) VALUES (
        OLD.id,
        OLD.comentario,
        OLD.calificacion,
        CURRENT_TIMESTAMP,
        'ELIMINADO'
    );
END//

DELIMITER ;