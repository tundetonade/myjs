	
<!DOCTYPE html>

<html lang="en-us">
    <head>
       <title><?=ucfirst(URL('page'))?> | <?=APP_NAME?></title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="<?=ROOT?>/assets/css/styles.css">

    </head>
    <body onload="reloaded()">
        <header>
            <h1><img src="<?=ROOT?>/assets/images/jslogo3.webp" class="logo">
                MY JavaScript Practice app</h1>
            <p>This site will be a testing ground for some of the javascript i am learning. </p>

        </header>
        <nav>
            <ul>
                <li><a href="<?=ROOT?>">Home</a></li>
                <li><a href="<?=ROOT?>\functions">functions</a></li>
                <li><a href="<?=ROOT?>\objects">objects</a></li>
                <li><a href="<?=ROOT?>\arrays">arrays</a></li>
                <li><a href="<?=ROOT?>\classes">classes</a></li>
                <li><a href="<?=ROOT?>\events">events</a></li>
            </ul>

        </nav>	
