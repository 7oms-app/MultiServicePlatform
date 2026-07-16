# MultiServicePlatform API Documentation

## Base
backend/api/

---

# Authentication

## Register
File:
register.php

Method:
POST

Inputs:
- name
- email
- password

Response:
- success
- message
- user data


## Login
File:
login.php

Method:
POST

Inputs:
- email
- password

Response:
- token
- user data


## Logout
File:
logout.php

Method:
POST

Header:
Authorization: Bearer TOKEN


---

# Users

## Get Profile

File:
get_profile.php

Method:
GET

Header:
Authorization: Bearer TOKEN


## Update Profile

File:
update_profile.php

Method:
POST

Header:
Authorization: Bearer TOKEN


---

# Providers

## Register Provider

File:
provider_register.php

Method:
POST


## Provider Profile

File:
provider_profile.php

Method:
GET

Input:
provider_id


## Search Providers

File:
search_providers.php

Method:
GET

Input:
keyword


## Provider Services

File:
get_provider_services.php

Method:
GET

Input:
provider_id


## Provider Reviews

File:
get_provider_reviews.php

Method:
GET

Input:
provider_id


---

# Services

## Add Service

File:
add_service.php

Method:
POST

Header:
Authorization: Bearer TOKEN


## Update Service

File:
update_service.php

Method:
POST

Header:
Authorization: Bearer TOKEN


## Delete Service

File:
delete_service.php

Method:
POST

Header:
Authorization: Bearer TOKEN


---

# Reviews

## Add Review

File:
add_review.php

Method:
POST

Header:
Authorization: Bearer TOKEN

Inputs:
- provider_id
- rating
- comment


---

# Bookings

## Create Booking

File:
create_booking.php

Method:
POST

Header:
Authorization: Bearer TOKEN


## User Bookings

File:
get_user_bookings.php

Method:
GET

Header:
Authorization: Bearer TOKEN


## Provider Bookings

File:
get_provider_bookings.php

Method:
GET

Header:
Authorization: Bearer TOKEN


## Update Booking Status

File:
update_booking_status.php

Method:
POST

Header:
Authorization: Bearer TOKEN


---

# Messages

## Send Message

File:
send_message.php

Method:
POST

Header:
Authorization: Bearer TOKEN


## Get Messages

File:
get_messages.php

Method:
GET

Header:
Authorization: Bearer TOKEN


---

# Notifications

## Send Notification

File:
send_notification.php

Method:
POST


## Get Notifications

File:
get_notifications.php

Method:
GET

Header:
Authorization: Bearer TOKEN


---

# VIP

## Activate VIP

File:
activate_vip.php

Method:
POST

Header:
ls -l API_DOCUMENTATION.md
