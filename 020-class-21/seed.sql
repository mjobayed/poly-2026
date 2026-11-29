DROP DATABASE IF EXISTS cv;
CREATE DATABASE cv;

USE cv;

CREATE TABLE cv_user (
    u_id INT AUTO_INCREMENT PRIMARY KEY,
    u_name VARCHAR(255) NULL,
    u_phone VARCHAR(50) NULL,
    u_email VARCHAR(100) NULL,
    u_username VARCHAR(100) NULL,
    u_password VARCHAR(100) NULL,
    u_status VARCHAR(50) NULL,
    u_slug VARCHAR(50) NULL
);

CREATE TABLE personal (
    ps_id INT AUTO_INCREMENT PRIMARY KEY,
    ps_name VARCHAR(255) NULL,
    ps_des TEXT NULL,
    ps_img VARCHAR(100) NULL,
    ps_furl TEXT NULL,
    ps_turl TEXT NULL,
    ps_lurl TEXT NULL,
    ps_iurl TEXT NULL,
    ps_status VARCHAR(100) NULL,
    ps_slug VARCHAR(100) NULL
);

INSERT INTO cv_user (u_name, u_phone, u_email, u_username, u_password, u_status, u_slug) VALUES ('Md. Raju Islam', '01578653234', 'hello@rajus.com', 'rajus', 'Notreallyapassword', 'Active', '6b0284404aa93');
