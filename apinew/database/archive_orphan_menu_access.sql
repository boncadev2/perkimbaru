-- Archive grants whose role or menu no longer exists. No valid grant is changed.
CREATE TABLE IF NOT EXISTS menu_access_orphan_archive LIKE menu_access;

START TRANSACTION;
INSERT INTO menu_access_orphan_archive
SELECT a.*
FROM menu_access a
LEFT JOIN roles r ON r.id = a.role_id
LEFT JOIN menus m ON m.id = a.menu_id
WHERE (r.id IS NULL OR m.id IS NULL)
  AND NOT EXISTS (SELECT 1 FROM menu_access_orphan_archive archived WHERE archived.id = a.id);

DELETE a
FROM menu_access a
JOIN menu_access_orphan_archive archived
  ON archived.id = a.id AND archived.role_id = a.role_id AND archived.menu_id = a.menu_id
LEFT JOIN roles r ON r.id = a.role_id
LEFT JOIN menus m ON m.id = a.menu_id
WHERE r.id IS NULL OR m.id IS NULL;

SELECT ROW_COUNT() AS archived_grants_removed;
COMMIT;
