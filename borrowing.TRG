TYPE=TRIGGERS
triggers='CREATE DEFINER=`root`@`localhost` TRIGGER sync_equipment_status\nAFTER UPDATE ON borrowing\nFOR EACH ROW\nBEGIN\n    UPDATE equipment\n    SET status = NEW.status\n    WHERE equipment_id = NEW.equipment_id;\nEND'
sql_modes=1098907648
definers='root@localhost'
client_cs_names='utf8mb4'
connection_cl_names='utf8mb4_unicode_ci'
db_cl_names='utf8mb4_general_ci'
created=1777610020422031
