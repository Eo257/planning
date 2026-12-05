-- 카페24 DB 관리 도구(phpMyAdmin 등)에서 한 번 실행합니다.
CREATE TABLE votes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  menu VARCHAR(20) COLLATE utf8mb4_bin NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE lunch_menus (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  -- utf8mb4_bin: 이모지만 다른 이름도 서로 다른 메뉴로 본다.
  name VARCHAR(20) COLLATE utf8mb4_bin NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO lunch_menus (name) VALUES ('김치찌개'), ('돈가스'), ('비빔밥'), ('라면'), ('샐러드');
