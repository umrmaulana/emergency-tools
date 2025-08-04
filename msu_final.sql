-- MSU Emergency Equipment Management System Database
-- Complete schema with foreign key constraints and sample data

-- Drop database if exists and create new one
DROP DATABASE IF EXISTS msu;
CREATE DATABASE msu;
USE msu;

-- ========================================
-- TABLE DEFINITIONS
-- ========================================

-- Tabel users (untuk login)
CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    npk VARCHAR(50) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    level VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel TM_locations
CREATE TABLE TM_locations (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    location_name VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel TM_equipments
CREATE TABLE TM_equipments (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    equipment_code VARCHAR(100) NOT NULL,
    equipment_type VARCHAR(100) NOT NULL,
    `desc` TEXT,
    name VARCHAR(255) NOT NULL,
    qrcode VARCHAR(100) UNIQUE,
    location_id BIGINT,
    last_check_date DATETIME,
    status VARCHAR(50) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (location_id) REFERENCES TM_locations(id),
    INDEX idx_equipment_code (equipment_code),
    INDEX idx_equipment_type (equipment_type)
);

-- Tabel tm_checksheet_templates (checksheet template)
CREATE TABLE tm_checksheet_templates (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    type_code VARCHAR(50),
    order_number BIGINT,
    item_name VARCHAR(255),
    standar_condition VARCHAR(255),
    standar_picture_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (type_code) REFERENCES TM_equipments(equipment_type)
);

-- Tabel TR_inspections
CREATE TABLE TR_inspections (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    equipment_code VARCHAR(100) NOT NULL,
    inspection_date DATETIME,
    inspector VARCHAR(255),
    overal_status VARCHAR(50),
    notes TEXT,
    approval_status VARCHAR(50) DEFAULT 'Pending',
    approved_by VARCHAR(255),
    approved_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (equipment_code) REFERENCES TM_equipments(equipment_code),
    INDEX idx_equipment_code_insp (equipment_code),
    INDEX idx_inspection_date (inspection_date)
);

-- Tabel TR_inspection_de (inspection details)
CREATE TABLE TR_inspection_de (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    inspection_id BIGINT NOT NULL,
    checksheet_item_id BIGINT NOT NULL,
    actual_condition VARCHAR(255),
    photo_url VARCHAR(255),
    note TEXT,
    status VARCHAR(50) DEFAULT 'OK',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inspection_id) REFERENCES TR_inspections(id) ON DELETE CASCADE,
    FOREIGN KEY (checksheet_item_id) REFERENCES tm_checksheet_templates(id)
);

-- Tabel TR_attachments
CREATE TABLE TR_attachments (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    inspection_detail_id BIGINT NOT NULL,
    file_path VARCHAR(255),
    file_name VARCHAR(255),
    file_type VARCHAR(50),
    file_size BIGINT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (inspection_detail_id) REFERENCES TR_inspection_de(id) ON DELETE CASCADE
);

-- ========================================
-- SAMPLE DATA
-- ========================================

-- Insert users
INSERT INTO users (npk, username, password, level) VALUES
('71030', 'umrmaulana', '$2y$10$5xKHUXB3UxcN5Yu/aE3ZX.2KWjz50NQiexCe.4ilOgIRJl5jEgn7m', 'superadmin'),
('12345', 'admin', '$2y$10$5xKHUXB3UxcN5Yu/aE3ZX.2KWjz50NQiexCe.4ilOgIRJl5jEgn7m', 'admin'),
('54321', 'inspector', '$2y$10$5xKHUXB3UxcN5Yu/aE3ZX.2KWjz50NQiexCe.4ilOgIRJl5jEgn7m', 'inspector'),
('11111', 'user', '$2y$10$5xKHUXB3UxcN5Yu/aE3ZX.2KWjz50NQiexCe.4ilOgIRJl5jEgn7m', 'user');

-- Insert locations
INSERT INTO TM_locations (location_name, description) VALUES
('Building A - Ground Floor', 'Main entrance and lobby area'),
('Building A - 1st Floor', 'Office and meeting rooms'),
('Building A - 2nd Floor', 'Management offices'),
('Building B - Ground Floor', 'Cafeteria and facilities'),
('Building B - 1st Floor', 'Laboratory and research'),
('Building C - Ground Floor', 'Warehouse and storage'),
('Parking Area A', 'Main parking area'),
('Parking Area B', 'Staff parking area'),
('Emergency Exit 1', 'Building A emergency exit'),
('Emergency Exit 2', 'Building B emergency exit'),
('Stairwell A1', 'Building A stairwell level 1'),
('Stairwell A2', 'Building A stairwell level 2'),
('Stairwell B1', 'Building B stairwell level 1'),
('Corridor A1', 'Building A corridor 1st floor'),
('Corridor A2', 'Building A corridor 2nd floor'),
('Server Room', 'IT server and network room'),
('Generator Room', 'Backup power generator room'),
('Main Gate', 'Security checkpoint main entrance'),
('Side Gate', 'Secondary entrance/exit'),
('Rooftop Area', 'Building rooftop access');

-- Insert equipment types (APAR)
INSERT INTO TM_equipments (equipment_code, equipment_type, `desc`, name, qrcode, location_id, last_check_date, status) VALUES
('APAR001', 'APAR', 'APAR Powder ABC 3KG - Unit 001', 'APAR Powder ABC 3KG - Unit 001', 'APAR001', 1, '2024-01-15 10:00:00', 'Active'),
('APAR002', 'APAR', 'APAR Powder ABC 3KG - Unit 002', 'APAR Powder ABC 3KG - Unit 002', 'APAR002', 2, '2024-01-15 10:30:00', 'Active'),
('APAR003', 'APAR', 'APAR Powder ABC 3KG - Unit 003', 'APAR Powder ABC 3KG - Unit 003', 'APAR003', 3, '2024-01-15 11:00:00', 'Active'),
('APAR004', 'APAR', 'APAR Powder ABC 3KG - Unit 004', 'APAR Powder ABC 3KG - Unit 004', 'APAR004', 4, '2024-01-15 11:30:00', 'Active'),
('APAR005', 'APAR', 'APAR Powder ABC 3KG - Unit 005', 'APAR Powder ABC 3KG - Unit 005', 'APAR005', 5, '2024-01-15 12:00:00', 'Active');

-- Insert equipment types (HYDRANT)
INSERT INTO TM_equipments (equipment_code, equipment_type, `desc`, name, qrcode, location_id, last_check_date, status) VALUES
('HYD001', 'HYDRANT', 'Fire Hydrant - Unit 001', 'Fire Hydrant - Unit 001', 'HYD001', 7, '2024-01-10 09:00:00', 'Active'),
('HYD002', 'HYDRANT', 'Fire Hydrant - Unit 002', 'Fire Hydrant - Unit 002', 'HYD002', 8, '2024-01-10 09:30:00', 'Active'),
('HYD003', 'HYDRANT', 'Fire Hydrant - Unit 003', 'Fire Hydrant - Unit 003', 'HYD003', 18, '2024-01-10 10:00:00', 'Active'),
('HYD004', 'HYDRANT', 'Fire Hydrant - Unit 004', 'Fire Hydrant - Unit 004', 'HYD004', 19, '2024-01-10 10:30:00', 'Active'),
('HYD005', 'HYDRANT', 'Fire Hydrant - Unit 005', 'Fire Hydrant - Unit 005', 'HYD005', 20, '2024-01-10 11:00:00', 'Active');

-- Insert checksheet templates for APAR
INSERT INTO tm_checksheet_templates (type_code, order_number, item_name, standar_condition, standar_picture_url) VALUES
('APAR', 1, 'Pin Safety', 'Pin safety terpasang dengan baik dan tidak rusak', '/assets/img/apar/pin_safety.jpg'),
('APAR', 2, 'Pressure Gauge', 'Jarum pressure gauge berada di area hijau', '/assets/img/apar/pressure_gauge.jpg'),
('APAR', 3, 'Tabung Kondisi', 'Tabung tidak penyok, tidak berkarat, dan bersih', '/assets/img/apar/tabung_kondisi.jpg'),
('APAR', 4, 'Selang', 'Selang tidak retak, tidak tersumbat, dan fleksibel', '/assets/img/apar/selang.jpg'),
('APAR', 5, 'Nozzle', 'Nozzle bersih dan tidak tersumbat', '/assets/img/apar/nozzle.jpg'),
('APAR', 6, 'Label Tanggal', 'Label tanggal kadaluarsa masih valid', '/assets/img/apar/label_tanggal.jpg'),
('APAR', 7, 'Bracket/Gantungan', 'Bracket terpasang kuat dan tidak rusak', '/assets/img/apar/bracket.jpg'),
('APAR', 8, 'Lokasi Akses', 'Lokasi mudah diakses tanpa halangan', '/assets/img/apar/lokasi_akses.jpg'),
('APAR', 9, 'Signage', 'Papan petunjuk APAR terlihat jelas', '/assets/img/apar/signage.jpg'),
('APAR', 10, 'Seal Kondisi', 'Seal tidak rusak dan masih utuh', '/assets/img/apar/seal.jpg');

-- Insert checksheet templates for HYDRANT
INSERT INTO tm_checksheet_templates (type_code, order_number, item_name, standar_condition, standar_picture_url) VALUES
('HYDRANT', 1, 'Box Hydrant', 'Box dalam kondisi baik, tidak rusak, dan dapat dibuka', '/assets/img/hydrant/box_hydrant.jpg'),
('HYDRANT', 2, 'Kunci Box', 'Kunci tersedia dan dapat digunakan', '/assets/img/hydrant/kunci_box.jpg'),
('HYDRANT', 3, 'Katup Utama', 'Katup dapat dibuka dan ditutup dengan lancar', '/assets/img/hydrant/katup_utama.jpg'),
('HYDRANT', 4, 'Selang Hydrant', 'Selang dalam kondisi baik, tidak bocor', '/assets/img/hydrant/selang_hydrant.jpg'),
('HYDRANT', 5, 'Nozzle Hydrant', 'Nozzle bersih dan dapat berfungsi normal', '/assets/img/hydrant/nozzle_hydrant.jpg'),
('HYDRANT', 6, 'Tekanan Air', 'Tekanan air memadai saat ditest', '/assets/img/hydrant/tekanan_air.jpg'),
('HYDRANT', 7, 'Kopling', 'Kopling dapat terpasang dengan baik', '/assets/img/hydrant/kopling.jpg'),
('HYDRANT', 8, 'Signage Hydrant', 'Papan petunjuk hydrant terlihat jelas', '/assets/img/hydrant/signage_hydrant.jpg'),
('HYDRANT', 9, 'Area Sekitar', 'Area sekitar hydrant bersih dan bebas halangan', '/assets/img/hydrant/area_sekitar.jpg'),
('HYDRANT', 10, 'Drain Valve', 'Drain valve berfungsi dengan baik', '/assets/img/hydrant/drain_valve.jpg');

-- Insert sample inspections
INSERT INTO TR_inspections (equipment_code, inspection_date, inspector, overal_status, notes, approval_status, approved_by, approved_at) VALUES
('APAR001', '2024-01-15 10:00:00', 'John Doe', 'Good', 'Semua komponen dalam kondisi baik', 'Approved', 'umrmaulana', '2024-01-15 15:00:00'),
('APAR002', '2024-01-15 10:30:00', 'Jane Smith', 'Good', 'Kondisi normal, tidak ada masalah', 'Approved', 'umrmaulana', '2024-01-15 15:30:00'),
('HYD001', '2024-01-10 09:00:00', 'Bob Wilson', 'Warning', 'Tekanan air sedikit kurang', 'Pending', NULL, NULL),
('HYD002', '2024-01-10 09:30:00', 'Alice Brown', 'Good', 'Semua komponen berfungsi normal', 'Approved', 'umrmaulana', '2024-01-10 14:00:00');

-- Insert sample inspection details
INSERT INTO TR_inspection_de (inspection_id, checksheet_item_id, actual_condition, photo_url, note, status) VALUES
-- Details for inspection ID 1 (APAR)
(1, 1, 'Pin safety terpasang dengan baik', '/uploads/inspections/1/pin_safety.jpg', 'Normal', 'OK'),
(1, 2, 'Jarum di area hijau', '/uploads/inspections/1/pressure_gauge.jpg', 'Tekanan normal', 'OK'),
(1, 3, 'Tabung bersih dan tidak berkarat', '/uploads/inspections/1/tabung.jpg', 'Kondisi baik', 'OK'),
-- Details for inspection ID 2 (APAR)
(2, 1, 'Pin safety dalam kondisi baik', '/uploads/inspections/2/pin_safety.jpg', 'Normal', 'OK'),
(2, 2, 'Pressure normal', '/uploads/inspections/2/pressure_gauge.jpg', 'OK', 'OK'),
-- Details for inspection ID 3 (HYDRANT)
(3, 11, 'Box dapat dibuka dengan normal', '/uploads/inspections/3/box_hydrant.jpg', 'Normal', 'OK'),
(3, 16, 'Tekanan agak kurang dari standar', '/uploads/inspections/3/tekanan_air.jpg', 'Perlu perbaikan', 'Warning'),
-- Details for inspection ID 4 (HYDRANT)
(4, 11, 'Box hydrant dalam kondisi baik', '/uploads/inspections/4/box_hydrant.jpg', 'Normal', 'OK'),
(4, 16, 'Tekanan air memadai', '/uploads/inspections/4/tekanan_air.jpg', 'Normal', 'OK');

-- ========================================
-- VIEWS FOR REPORTING
-- ========================================

-- View untuk summary equipment per lokasi
CREATE VIEW v_equipment_summary AS
SELECT 
    l.location_name,
    e.equipment_type,
    e.equipment_code,
    COUNT(e.id) as total_equipment,
    SUM(CASE WHEN e.status = 'Active' THEN 1 ELSE 0 END) as active_count,
    SUM(CASE WHEN e.status = 'Inactive' THEN 1 ELSE 0 END) as inactive_count,
    SUM(CASE WHEN e.status = 'Maintenance' THEN 1 ELSE 0 END) as maintenance_count
FROM TM_locations l
LEFT JOIN TM_equipments e ON l.id = e.location_id
GROUP BY l.id, l.location_name, e.equipment_type, e.equipment_code
ORDER BY l.location_name, e.equipment_type;

-- View untuk inspection summary
CREATE VIEW v_inspection_summary AS
SELECT 
    e.equipment_code,
    e.equipment_type,
    e.desc as equipment_description,
    l.location_name,
    i.inspection_date,
    i.inspector,
    i.overal_status,
    i.approval_status,
    COUNT(id_detail.id) as total_check_items,
    SUM(CASE WHEN id_detail.status = 'OK' THEN 1 ELSE 0 END) as ok_items,
    SUM(CASE WHEN id_detail.status = 'Warning' THEN 1 ELSE 0 END) as warning_items,
    SUM(CASE WHEN id_detail.status = 'Critical' THEN 1 ELSE 0 END) as critical_items
FROM TR_inspections i
JOIN TM_equipments e ON i.equipment_code = e.equipment_code
JOIN TM_locations l ON e.location_id = l.id
LEFT JOIN TR_inspection_de id_detail ON i.id = id_detail.inspection_id
GROUP BY i.id, e.equipment_code, e.equipment_type, e.desc, l.location_name, i.inspection_date, i.inspector, i.overal_status, i.approval_status
ORDER BY i.inspection_date DESC;

-- View untuk equipment yang perlu inspeksi
CREATE VIEW v_equipment_due_inspection AS
SELECT 
    e.id,
    e.equipment_code,
    e.equipment_type,
    e.desc,
    l.location_name,
    e.last_check_date,
    DATEDIFF(CURDATE(), e.last_check_date) as days_since_last_check,
    CASE 
        WHEN DATEDIFF(CURDATE(), e.last_check_date) > 30 THEN 'Overdue'
        WHEN DATEDIFF(CURDATE(), e.last_check_date) > 25 THEN 'Due Soon'
        ELSE 'On Schedule'
    END as inspection_status
FROM TM_equipments e
JOIN TM_locations l ON e.location_id = l.id
WHERE e.status = 'Active'
ORDER BY days_since_last_check DESC;

-- ========================================
-- STORED PROCEDURES
-- ========================================

DELIMITER //

-- Procedure untuk generate bulk equipment
CREATE PROCEDURE sp_generate_bulk_equipment(
    IN p_equipment_type VARCHAR(100),
    IN p_quantity INT,
    IN p_start_location_id BIGINT
)
BEGIN
    DECLARE i INT DEFAULT 1;
    DECLARE v_equipment_code VARCHAR(100);
    DECLARE v_equipment_type VARCHAR(100);
    DECLARE v_desc TEXT;
    DECLARE v_qrcode VARCHAR(100);
    DECLARE v_name VARCHAR(255);
    DECLARE v_location_id BIGINT;
    
    WHILE i <= p_quantity DO
        -- Generate fields based on equipment type
        IF p_equipment_type = 'APAR' THEN
            SET v_equipment_code = CONCAT('APAR', LPAD(i + 5, 3, '0'));
            SET v_equipment_type = 'APAR';
            SET v_desc = CONCAT('APAR POWDER ABC 3KG - UNIT ', LPAD(i + 5, 3, '0'));
            SET v_qrcode = CONCAT('APAR', LPAD(i + 5, 3, '0'));
            SET v_name = CONCAT('APAR POWDER ABC 3KG - UNIT ', LPAD(i + 5, 3, '0'));
        ELSEIF p_equipment_type = 'HYDRANT' THEN
            SET v_equipment_code = CONCAT('HYD', LPAD(i + 5, 3, '0'));
            SET v_equipment_type = 'HYDRANT';
            SET v_desc = CONCAT('FIRE HYDRANT - UNIT ', LPAD(i + 5, 3, '0'));
            SET v_qrcode = CONCAT('HYD', LPAD(i + 5, 3, '0'));
            SET v_name = CONCAT('FIRE HYDRANT - UNIT ', LPAD(i + 5, 3, '0'));
        END IF;
        
        -- Calculate location_id (cycle through available locations)
        SET v_location_id = ((i - 1) MOD 20) + 1;
        
        INSERT INTO TM_equipments (equipment_code, equipment_type, `desc`, name, qrcode, location_id, last_check_date, status)
        VALUES (v_equipment_code, v_equipment_type, v_desc, v_name, v_qrcode, v_location_id, DATE_SUB(NOW(), INTERVAL FLOOR(RAND() * 30) DAY), 'Active');
        
        SET i = i + 1;
    END WHILE;
END //

-- Procedure untuk update equipment status setelah inspeksi
CREATE PROCEDURE sp_update_equipment_after_inspection(
    IN p_inspection_id BIGINT
)
BEGIN
    DECLARE v_equipment_code VARCHAR(100);
    DECLARE v_overal_status VARCHAR(50);
    
    -- Get inspection details
    SELECT equipment_code, overal_status 
    INTO v_equipment_code, v_overal_status
    FROM TR_inspections 
    WHERE id = p_inspection_id;
    
    -- Update equipment last_check_date and status if needed
    UPDATE TM_equipments 
    SET last_check_date = NOW(),
        status = CASE 
            WHEN v_overal_status = 'Critical' THEN 'Maintenance'
            ELSE status
        END
    WHERE equipment_code = v_equipment_code;
END //

DELIMITER ;

-- ========================================
-- INDEXES FOR PERFORMANCE
-- ========================================

-- Additional indexes for better performance
CREATE INDEX idx_equipment_status ON TM_equipments(status);
CREATE INDEX idx_equipment_last_check ON TM_equipments(last_check_date);
CREATE INDEX idx_inspection_status ON TR_inspections(overal_status);
CREATE INDEX idx_inspection_approval ON TR_inspections(approval_status);
CREATE INDEX idx_inspection_detail_status ON TR_inspection_de(status);

-- ========================================
-- EXECUTE BULK DATA GENERATION
-- ========================================

-- Generate 117 APAR units (total will be 122 including existing 5)
CALL sp_generate_bulk_equipment('APAR', 112, 1);

-- Generate 50 Hydrant units (total will be 55 including existing 5)  
CALL sp_generate_bulk_equipment('HYDRANT', 45, 1);

-- ========================================
-- FINAL DATA VERIFICATION
-- ========================================

-- Show summary of created data
SELECT 'Equipment Summary' as Info;
SELECT equipment_type, COUNT(*) as total_count FROM TM_equipments GROUP BY equipment_type;

SELECT 'Location Summary' as Info;
SELECT COUNT(*) as total_locations FROM TM_locations;

SELECT 'Checksheet Template Summary' as Info;
SELECT type_code, COUNT(*) as template_items FROM tm_checksheet_templates GROUP BY type_code;

SELECT 'User Summary' as Info;
SELECT COUNT(*) as total_users FROM users;

-- Show sample from each table
SELECT 'Sample Equipment Data' as Info;
SELECT * FROM TM_equipments LIMIT 5;

SELECT 'Sample Inspection Data' as Info;
SELECT * FROM TR_inspections LIMIT 3;

-- ========================================
-- UPDATE EXISTING DATA TO UPPERCASE
-- ========================================

-- Update existing data to use uppercase equipment_type and descriptions
UPDATE TM_equipments SET 
    equipment_type = UPPER(equipment_type),
    `desc` = CASE 
        WHEN equipment_type = 'apar' OR equipment_code = 'APAR' THEN 
            REPLACE(UPPER(`desc`), 'UNIT', 'UNIT')
        WHEN equipment_type = 'hydrant' OR equipment_code = 'HYDRANT' THEN 
            REPLACE(UPPER(`desc`), 'UNIT', 'UNIT')
        ELSE UPPER(`desc`)
    END,
    name = CASE 
        WHEN equipment_type = 'apar' OR equipment_code = 'APAR' THEN 
            REPLACE(UPPER(name), 'UNIT', 'UNIT')
        WHEN equipment_type = 'hydrant' OR equipment_code = 'HYDRANT' THEN 
            REPLACE(UPPER(name), 'UNIT', 'UNIT')
        ELSE UPPER(name)
    END
WHERE equipment_type IS NOT NULL;

-- Show updated summary
SELECT 'Updated Equipment Summary' as Info;
SELECT equipment_type, COUNT(*) as total_count FROM TM_equipments GROUP BY equipment_type;
