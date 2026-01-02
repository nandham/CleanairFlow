use cleanairflow;
BEGIN;		    
		    
CREATE TABLE `tbl_customer_detail` (
 `CustomerId` int NOT NULL AUTO_INCREMENT,
 `CustomerName` varchar(200) NOT NULL,
 `CustomerMobile` varchar(10) NOT NULL,
 `CustomerEmail` varchar(200) NOT NULL,
 `Status` char(1) NOT NULL COMMENT 'A -> Active, D -> Inactive ',
 `SendMail` char(1) NOT NULL DEFAULT '0' COMMENT '0 -> Not Send , 1 -> send',
 `CreatedBy` varchar(20) NOT NULL,
 `CreatedDate` datetime NOT NULL,
 `ModifiedBy` varchar(20) DEFAULT NULL,
 `ModifiedDate` datetime DEFAULT NULL,
 `systime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY (`CustomerId`)
) ENGINE=InnoDB;

COMMIT;
