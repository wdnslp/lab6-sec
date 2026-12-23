-- Користувач застосунку: тільки ті права, які потрібні сторінкам
CREATE USER IF NOT EXISTS 'app_sec'@'%' IDENTIFIED BY 'AppSec#Pass2026';

-- вхід, профіль, переказ (password_md5 застосунку не потрібен)
GRANT SELECT (id, login, password_hash, role, email, secret_note, balance), UPDATE (balance)
  ON secdemo.users TO 'app_sec'@'%';
-- пошук
GRANT SELECT ON secdemo.students TO 'app_sec'@'%';
-- гостьова книга
GRANT SELECT, INSERT ON secdemo.messages TO 'app_sec'@'%';
