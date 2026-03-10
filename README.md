# attendance-check-in
## The purpose
Attendance management using google forms.\
Attendees scan a QR code to submit form with token.\
We use token to avoid cheating. The tokens can change redgularly.\
The purpose of this small PHP web application is show QR codes for attendees to scan.

## Prepare
### Download phpqrcode
https://sourceforge.net/projects/phpqrcode/ \
Download phpqrcode and place it as a phpqrcode directory.

### Create config.php
Create and define your google form URL and token field.\
Also you need to define createToken() function.
```
<?php

class Constants {
  const FORM_URL = "Write Your Google Form URL";
  const TOKEN_FIELD = "entry." . "Write Your token filed number.";

  public static function createToken() {
    # Create token and return it.
  }
}
```
