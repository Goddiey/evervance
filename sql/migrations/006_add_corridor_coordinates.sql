ALTER TABLE `operating_corridors`
    ADD COLUMN `destination_latitude` DECIMAL(10,7) DEFAULT NULL AFTER `destination_name`,
    ADD COLUMN `destination_longitude` DECIMAL(10,7) DEFAULT NULL AFTER `destination_latitude`;

UPDATE `operating_corridors` SET `destination_name`='Lubumbashi, Democratic Republic of Congo', `destination_latitude`=-11.6876000, `destination_longitude`=27.5026000 WHERE `route_key`='tz-drc';
UPDATE `operating_corridors` SET `destination_name`='Lusaka, Zambia', `destination_latitude`=-15.3875000, `destination_longitude`=28.3228000 WHERE `route_key`='tz-zambia';
UPDATE `operating_corridors` SET `destination_name`='Kigali, Rwanda', `destination_latitude`=-1.9441000, `destination_longitude`=30.0619000 WHERE `route_key`='tz-rwanda';
UPDATE `operating_corridors` SET `destination_name`='Lilongwe, Malawi', `destination_latitude`=-13.9626000, `destination_longitude`=33.7741000 WHERE `route_key`='tz-malawi';
UPDATE `operating_corridors` SET `destination_name`='Dodoma, Tanzania', `destination_latitude`=-6.1630000, `destination_longitude`=35.7516000 WHERE `route_key`='domestic-tz';
