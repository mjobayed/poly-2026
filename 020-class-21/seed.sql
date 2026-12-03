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

CREATE TABLE about (
    a_id INT AUTO_INCREMENT PRIMARY KEY,
    a_name VARCHAR(255) NULL,
    a_des TEXT NULL,
    a_deg VARCHAR(100) NULL,
    a_phone VARCHAR(100) NULL,
    a_add TEXT NULL,
    a_birthday VARCHAR(100) NULL,
    a_exp VARCHAR(100) NULL,
    a_email VARCHAR(100) NULL,
    a_free VARCHAR(100) NULL,
    a_status VARCHAR(100) NULL,
    a_slug VARCHAR(100) NULL
);

INSERT INTO cv_user (u_name, u_phone, u_email, u_username, u_password, u_status, u_slug) VALUES ('Md. Jobayed Islam', '01578653234', 'contact@mjobayed.com', 'mjobayed', 'Notreallyapassword', 'Active', '6b0284404aa93');

INSERT INTO personal (ps_name, ps_des, ps_img, ps_furl, ps_turl, ps_lurl, ps_iurl, ps_status, ps_slug) VALUES
    ('Md. Jobayed Islam', 'Tester of code', 'upload/image-01.png', 'https://facebook.com/none', 'https://x.com/mjobayedislam', 'https://linkedin.com/none', 'https://instagram.com/none', 'Active', '6b0bbea9f31aa'),
    ('Jubayed Reza Dibbo', 'Web Developer', 'upload/image-02.png', 'https://facebook.com/none', 'https://x.com/none', 'https://linkedin.com/none', 'https://instagram.com/none', 'Active', '6b0e5cd7c00d5'),
    ('Md. Musanur Islam', 'Managing Director', 'upload/image-01.png', 'https://facebook.com/none', 'https://x.com/none', 'https://linkedin.com/none', 'https://instagram.com/none', 'Active', '6b0e5cd7c00d5');

INSERT INTO about (a_name, a_des, a_deg, a_phone, a_add, a_birthday, a_exp, a_email, a_free, a_status, a_slug) VALUES
    ('Md. Jobayed Islam', 'Testing and breaking code.', 'Diploma', '01345678909', 'Bangladesh', '01/01/2000', '2 years', 'contact@mjobayed.com', 'Available', 'Active', '6b10f9ab9daac');
