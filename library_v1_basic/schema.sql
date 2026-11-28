-- Library database (matches the assignment's four tables + an optional Feedback table for Stage 7)
CREATE DATABASE IF NOT EXISTS library CHARACTER SET utf8mb4;
USE library;
DROP TABLE IF EXISTS Feedback, Reservations, Books, Categories, Users;
CREATE TABLE Users(Username VARCHAR(20) PRIMARY KEY,Password VARCHAR(255) NOT NULL,FirstName VARCHAR(40) NOT NULL,Surname VARCHAR(40) NOT NULL,AddressLine1 VARCHAR(80) NOT NULL,AddressLine2 VARCHAR(80) NOT NULL,City VARCHAR(40) NOT NULL,Telephone VARCHAR(12) NOT NULL,Mobile CHAR(10) NOT NULL);
CREATE TABLE Categories(CategoryID CHAR(3) PRIMARY KEY,CategoryDescription VARCHAR(40) NOT NULL);
CREATE TABLE Books(ISBN VARCHAR(20) PRIMARY KEY,BookTitle VARCHAR(120) NOT NULL,Author VARCHAR(80) NOT NULL,Edition INT NOT NULL,Year INT NOT NULL,CategoryID CHAR(3) NOT NULL,Reserved CHAR(1) NOT NULL DEFAULT 'N',FOREIGN KEY(CategoryID) REFERENCES Categories(CategoryID));
CREATE TABLE Reservations(ISBN VARCHAR(20) PRIMARY KEY,Username VARCHAR(20) NOT NULL,ReservedDate DATE NOT NULL,FOREIGN KEY(ISBN) REFERENCES Books(ISBN),FOREIGN KEY(Username) REFERENCES Users(Username));
CREATE TABLE Feedback(FeedbackID INT AUTO_INCREMENT PRIMARY KEY,Username VARCHAR(20) NULL,Rating TINYINT NOT NULL,Comment TEXT,Response TEXT NULL,CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO Categories VALUES('001','Health'),('002','Business'),('003','Biography'),('004','Technology'),('005','Travel'),('006','Self-Help'),('007','Cookery'),('008','Fiction');
-- Passwords are stored as bcrypt hashes (plain text: t1234s, kj7899, 123456)
INSERT INTO Users VALUES
('alanjmckenna','$2y$10$jFQSbZHO3EBFKvFRvCp.oe.9VVPmTvAWb.Bwrf7QUgDK0U174yyzS','Alan','McKenna','38 Cranley Road','Fairview','Dublin','9998377','0856625567'),
('joecrotty','$2y$10$mt8Ajs2.Fs154bAkvuz8GOQs.UE4W0JkqmhWhlxm8yHKZ5j1GqGpO','Joseph','Crotty','Apt 5 Clyde Road','Donnybrook','Dublin','8887889','0876654456'),
('tommy100','$2y$10$Nso5c1Ff4Q3Xv7ubsQ3wYeXjF1UuvZui5fsIvwWQjGq.xLF073qGy','Tom','Behan','14 Hyde Road','Dalkey','Dublin','9983747','0876738782');
INSERT INTO Books VALUES
('093-403992','Computers in Business','Alicia Oneill',3,1997,'003','N'),
('23472-8729','Exploring Peru','Stephanie Birchill',4,2005,'005','N'),
('237-34823','Business Strategy','Joe Peppard',2,2002,'002','N'),
('23u8-923849','A guide to nutrition','John Thorpe',2,1997,'001','N'),
('2983-3494','Cooking for children','Anabelle Sharpe',1,2003,'007','N'),
('82n8-308','computers for idiots','Susan O''Neill',5,1998,'004','N'),
('9823-23984','My life in picture','Kevin Graham',8,2004,'001','N'),
('9823-2403-0','DaVinci Code','Dan Brown',1,2003,'008','N'),
('98234-029384','My ranch in Texas','George Bush',1,2005,'001','Y'),
('9823-98345','How to cook Italian food','Jamie Oliver',2,2005,'007','Y'),
('9823-98487','Optimising your business','Cleo Blair',1,2001,'002','N'),
('988745-234','Tara Road','Maeve Binchy',4,2002,'008','N'),
('993-004-00','My life in bits','John Smith',1,2001,'001','N'),
('9987-0039882','Shooting History','Jon Snow',1,2003,'001','N'),
('9780735211292','Atomic Habits','James Clear',1,2018,'006','N'),
('9781451648539','Steve Jobs','Walter Isaacson',1,2011,'003','N'),
('9780132350884','Clean Code','Robert C. Martin',1,2008,'004','N'),
('9780307887894','The Lean Startup','Eric Ries',1,2011,'002','N'),
('9780385486804','Into the Wild','Jon Krakauer',1,1996,'005','N'),
('9780743269513','The 7 Habits of Highly Effective People','Stephen R. Covey',1,2004,'006','N'),
('9781476753836','Salt, Fat, Acid, Heat','Samin Nosrat',1,2017,'007','N'),
('9781501144318','Why We Sleep','Matthew Walker',1,2017,'001','N'),
('9780141439518','Pride and Prejudice','Jane Austen',1,2003,'008','N'),
('9780553418026','The Martian','Andy Weir',1,2014,'008','N');
INSERT INTO Reservations VALUES('98234-029384','joecrotty','2008-10-11'),('9823-98345','tommy100','2008-10-11');
INSERT INTO Feedback(Username,Rating,Comment,Response) VALUES
('tommy100',4,'Search was hard to use on my phone.','Fixed: the search form now stacks on small screens.'),
('joecrotty',5,'Would like to see how many books are still free.','Done: every result now shows Available or Reserved.'),
('alanjmckenna',3,'Some book details look out of date.','In progress: the catalogue is reviewed each term.'),
('tommy100',5,'The AI librarian found a good book straight away.','Kept: Page also shows whether each book is available.'),
('joecrotty',4,'The reservations list is clear. Please add due dates.','Planned: due dates will be added in the next review.'),
('alanjmckenna',5,'Love the notebook-style design.','Thank you: the design stays as it is.');
