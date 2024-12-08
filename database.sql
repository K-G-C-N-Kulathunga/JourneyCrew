CREATE TABLE country(
    country_code int(10),
    name varchar(100),
    currency varchar(60),
    flag varchar(255),
    PRIMARY KEY(country_code));

CREATE TABLE users(
    user_id varchar(255),
    first_name varchar(100),
    last_name varchar(100),
    nic varchar(15),
    email varchar(255),
    password varchar(255),
    date_of_birth date,
    gender varchar(10),
    street varchar(50),
    city varchar(50),
    province varchar(50),
    postal_code int(15),
    account_status varchar(100),
    country_code int(10), 
    PRIMARY KEY(user_id),
    FOREIGN KEY(country_code) REFERENCES Country(country_code));

CREATE TABLE user_mobile_number(
    user_id varchar(255),
    mobile_number integer(15),
    PRIMARY KEY(user_id,mobile_number),
    FOREIGN KEY(user_id) REFERENCES users(user_id));

CREATE TABLE country_language(
    country_code int(10),
    language varchar(100),
    PRIMARY KEY(country_code,language),
    FOREIGN KEY(country_code) REFERENCES country(country_code));

CREATE TABLE log(
    user_id varchar(255),
    session_id varchar(255),
    device_name varchar(100),
    logged_date timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    status varchar(100),
    PRIMARY KEY(user_id,session_id),
    FOREIGN KEY(user_id) REFERENCES users(user_id));

CREATE TABLE category(
    category_id int(11) AUTO_INCREMENT,
    name varchar(100),
    banner varchar(255),
    created_date timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    PRIMARY KEY(category_id));

CREATE TABLE offer(
    offer_id int(11),
    name varchar(100),
    description varchar(255),
    discount_precentage int(2),
    expire_date date,
    PRIMARY KEY(offer_id));

CREATE TABLE package(
    package_id int(11) AUTO_INCREMENT,
    name varchar(100) NOT NULL,
    description varchar(255),
    currency varchar(100) NOT NULL DEFAULT "USD",
    children_price int(10) NOT NULL,
    adult_price int(10) NOT NULL,
    offer_id int(11), PRIMARY KEY(package_id),
    FOREIGN KEY(offer_id) REFERENCES offer(offer_id));

CREATE TABLE travel_item(
    travel_item_id varchar(255),
    title varchar(255),
    description varchar(1500),
    age_range varchar(100),
    duration varchar(50),
    language varchar(30),
    start_time time NOT NULL,
    max_per_group int(5),
    thumbnail varchar(255),
    what_is_include varchar(500),
    what_is_not_include varchar(500),
    what_to_expect varchar(500),
    depature_details varchar(500),
    return_details varchar(500),
    accessibility varchar(500),
    additional_information varchar(500),
    status varchar(100),
    PRIMARY KEY(travel_item_id));

CREATE TABLE travel_item_photo(
    travel_item_id varchar(255),
    photo varchar(255),
    PRIMARY KEY(travel_item_id,photo),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id));

CREATE TABLE travel_item_itinerary(
    travel_item_id varchar(255),
    id int(11),
    title varchar(255),
    sub_title varchar(255),
    description varchar(500),
    flow_order int(11),
    image varchar(255),
    PRIMARY KEY(travel_item_id,id),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id));

CREATE TABLE travel_item_category(
    category_id int(11),
    travel_item_id varchar(255),
    PRIMARY KEY(category_id,travel_item_id),
    FOREIGN KEY(category_id) REFERENCES category(category_id),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id));

CREATE TABLE travel_item_package(
    package_id int(11),
    travel_item_id varchar(255),
    package_added_date timestamp NOT NULL DEFAULT CURRENT_TIME(),
    PRIMARY KEY(package_id,travel_item_id),
    FOREIGN KEY(package_id) REFERENCES package(package_id),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id));

CREATE TABLE wish_list(
    user_id varchar(255),
    travel_item_id varchar(255),
    added_date timestamp NOT NULL DEFAULT CURRENT_TIME(),
    PRIMARY KEY(user_id,travel_item_id),
    FOREIGN KEY(user_id) REFERENCES users(user_id),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id));

CREATE TABLE review(
    user_id varchar(255),
    travel_item_id varchar(255),
    review varchar(500),
    rating int(1),
    added_date timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    PRIMARY KEY(user_id,travel_item_id),
    FOREIGN KEY(user_id) REFERENCES users(user_id),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id));

CREATE TABLE payment(
    payment_id int(11),
    payment_method varchar(30),
    ref_no varchar(100),
    amount int(10),
    currency varchar(10),
    date timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    status varchar(100),
    user_id varchar(255),
    PRIMARY KEY(payment_id),
    FOREIGN KEY(user_id) REFERENCES users(user_id));

CREATE TABLE purchase(
    user_id varchar(255),
    travel_item_id varchar(255),
    package_id int(11),
    payment_id int(11),
    adult_count int(2),
    children_count int(2),
    participation_date DATE NOT NULL,
    purchased_date timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP(),
    status varchar(100),
    PRIMARY KEY(user_id,travel_item_id,package_id,payment_id),
    FOREIGN KEY(user_id) REFERENCES users(user_id),
    FOREIGN KEY(travel_item_id) REFERENCES travel_item(travel_item_id),
    FOREIGN KEY(package_id) REFERENCES package(package_id),
    FOREIGN KEY(payment_id) REFERENCES payment(payment_id));

CREATE TABLE `cardpayment` (
  `pay_id` int(100) PRIMARY KEY AUTO_INCREMENT,
  `card_no` int(20) NOT NULL,
  `name_on_card` varchar(50) NOT NULL,
  `ex_mont` int(2) NOT NULL,
  `year` int(5) NOT NULL,
  `cvv` int(4) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `country` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL
);

CREATE TABLE `paypalpeyment` (
  `id` int(100) PRIMARY KEY AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `paypal_email` varchar(50) NOT NULL,
  `country` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL
);