INSERT INTO clients (id, name) VALUES
(1001, 'ООО Ромашка'),
(1002, 'ИП Иванов')
ON DUPLICATE KEY UPDATE name = VALUES(name);
