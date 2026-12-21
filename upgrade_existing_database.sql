-- OPTIONAL UPGRADE SCRIPT
-- Run this ONLY if you already installed the earlier BookEase Auto Care database.
-- Do not run this after importing database.sql into a fresh database.
USE bookease_db;

ALTER TABLE bookings
  ADD COLUMN vehicle_make VARCHAR(80) NOT NULL DEFAULT '' AFTER end_time,
  ADD COLUMN vehicle_model VARCHAR(80) NOT NULL DEFAULT '' AFTER vehicle_make,
  ADD COLUMN vehicle_plate VARCHAR(30) NOT NULL DEFAULT '' AFTER vehicle_model,
  ADD COLUMN notes TEXT NULL AFTER vehicle_plate,
  ADD INDEX idx_booking_day_status (booking_date, status, start_time);

UPDATE users
SET password = '$2y$12$yMVCStR7XIAiroCeI0rMDupLG13ILpNWb78sUL9Jvwmpmg5EEu1PC'
WHERE email = 'admin@bookease.com' AND role = 'admin';
