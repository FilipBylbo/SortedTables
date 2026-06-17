drop table if exists tasks;
create table tasks(
	id int primary key auto_increment,
	name varchar(30),
	description varchar(250),
	deadline DATE,
	priority int(2),
	blob™ blob
);