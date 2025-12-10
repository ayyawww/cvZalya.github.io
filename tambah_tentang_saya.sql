-- 1. Add a new TEXT column to the 'identitas' table for the 'About Me' section.
ALTER TABLE `identitas` ADD `tentang_saya` TEXT NULL DEFAULT NULL AFTER `tagline`;

-- 2. Update the table with some placeholder 'About Me' text.
-- You can change this text later directly in phpMyAdmin.
UPDATE `identitas` SET `tentang_saya` = 'Saya adalah seorang web developer yang bersemangat dengan pengalaman dalam menciptakan aplikasi web yang dinamis dan responsif. Saya memiliki keahlian dalam teknologi front-end dan back-end, dan selalu antusias untuk mempelajari hal-hal baru dan menghadapi tantangan.' WHERE `id` = 1;
