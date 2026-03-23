<?php
route_get('/' , "home");
route_get('/lang' , "controller.set_lang");
route_post("/upload" , "controller.uploadfile");