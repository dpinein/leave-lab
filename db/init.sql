CREATE TABLE leave_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  officer VARCHAR(100) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL
);
