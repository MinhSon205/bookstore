CREATE TABLE IF NOT EXISTS books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ten VARCHAR(200) NOT NULL,
  tacgia VARCHAR(100),
  gia INT DEFAULT 0
) DEFAULT CHARSET=utf8;
INSERT INTO books (ten, tacgia, gia) VALUES
('Lap trinh PHP co ban', 'Nguyen Van A', 120000),
('Docker cho nguoi moi', 'Tran Thi B', 150000);
