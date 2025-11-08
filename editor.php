<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'dbconnection.php';

$is_editing = false;
$post_title = '';
$post_content = '';
$post_id = null;
$form_action = 'createpost.php'; 

// Check if EDITING a post
if (isset($_GET['edit_id'])) {
    $is_editing = true;
    $post_id = $_GET['edit_id'];
    $form_action = 'updatepost.php';

    try {
        $sql = "SELECT * FROM blogpost WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$post_id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        // Authorization
        if (!$post || $post['user_id'] != $_SESSION['user_id']) {
            // Error handling
            header("Location: index.php");
            exit;
        }

        $post_title = $post['title'];
        $post_content = $post['content'];

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $is_editing ? 'Edit Post' : 'Create New Post'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><?php echo $is_editing ? 'Edit Your Post' : 'Create a New Post'; ?></h1>
        <nav>
         <a href="index.php">Back to Home</a>
        </nav>
    </header>

    <main>
        <form action="<?php echo $form_action; ?>" method="POST">
            
            <?php if ($is_editing): ?>
                <input type="hidden" name="post_id" value="<?php echo $post_id; ?>">
            <?php endif; ?>

            <div>
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post_title); ?>" required>
            </div>
            <div>
                <label for="content">Content:</label>
                <textarea id="content" name="content" required><?php echo htmlspecialchars($post_content); ?></textarea>
            </div>
            <button type="submit"><?php echo $is_editing ? 'Update Post' : 'Create Post'; ?></button>
        </form>
    </main>

    <script>
        // Imported EasyMDE styles code
        !function(e,t){"object"==typeof exports&&"object"==typeof module?module.exports=t():"function"==typeof define&&define.amd?define([],t):"object"==typeof exports?exports.EasyMDE=t():e.EasyMDE=t()}(window,function(){return function(e){var t={};function n(r){if(t[r])return t[r].exports;var o=t[r]={i:r,l:!1,exports:{}};return e[r].call(o.exports,o,o.exports,n),o.l=!0,o.exports}return n.m=e,n.c=t,n.d=function(e,t,r){n.o(e,t)||Object.defineProperty(e,t,{enumerable:!0,get:r})},n.r=function(e){"undefined"!=typeof Symbol&&Symbol.toStringTag&&Object.defineProperty(e,Symbol.toStringTag,{value:"Module"}),Object.defineProperty(e,"__esModule",{value:!0})},n.t=function(e,t){if(1&t&&(e=n(e)),8&t)return e;if(4&t&&"object"==typeof e&&e&&e.__esModule)return e;var r=Object.create(null);if(n.r(r),Object.defineProperty(r,"default",{enumerable:!0,value:e}),2&t&&"string"!=typeof e)for(var o in e)n.d(r,o,function(t){return e[t]}.bind(null,o));return r},n.n=function(e){var t=e&&e.__esModule?function(){return e.default}:function(){return e};return n.d(t,"a",t),t},n.o=function(e,t){return Object.prototype.hasOwnProperty.call(e,t)},n.p="",n(n.s=25)}([function(e,t,n){},function(e,t,n){"use strict";n.r(t);var r={enter:13,escape:27,f9:120,f10:121,f11:122,tab:9,delete:46,backspace:8};t.default={markdownGuide:"https://www.markdownguide.org/basic-syntax/","fa-5":!0,fontAwesomeVersion:5,customIcons:{},icons:{bold:{name:"bold",action:function(e){e.toggleBold()},className:"fa fa-bold",title:"Bold"},italic:{name:"italic",action:function(e){e.toggleItalic()},className:"fa fa-italic",title:"Italic"},strikethrough:{name:"strikethrough",action:function(e){e.toggleStrikethrough()},className:"fa fa-strikethrough",title:"Strikethrough"},heading:{name:"heading",action:function(e){e.toggleHeadingSmaller()},className:"fa fa-header",title:"Heading"},"heading-smaller":{name:"heading-smaller",action:function(e){e.toggleHeadingSmaller()},className:"fa fa-header fa-header-x fa-header-smaller",title:"Smaller Heading"},"heading-bigger":{name:"heading-bigger",action:function(e){e.toggleHeadingBigger()},className:"fa fa-header fa-header-x fa-header-bigger",title:"Bigger Heading"},"heading-1":{name:"heading-1",action:function(e){e.toggleHeading1()},className:"fa fa-header fa-header-x header-1",title:"Big Heading"},"heading-2":{name:"heading-2",action:function(e){e.toggleHeading2()},className:"fa fa-header fa-header-x header-2",title:"Medium Heading"},"heading-3":{name:"heading-3",action:function(e){e.toggleHeading3()},className:"fa fa-header fa-header-x header-3",title:"Small Heading"},code:{name:"code",action:function(e){e.toggleCodeBlock()},className:"fa fa-code",title:"Code"},quote:{name:"quote",action:function(e){e.toggleBlockquote()},className:"fa fa-quote-left",title:"Quote"},"unordered-list":{name:"unordered-list",action:function(e){e.toggleUnorderedList()},className:"fa fa-list-ul",title:"Generic List"},"ordered-list":{name:"ordered-list",action:function(e){e.toggleOrderedList()},className:"fa fa-list-ol",title:"Numbered List"},"clean-block":{name:"clean-block",action:function(e){e.cleanBlock()},className:"fa fa-eraser fa-clean-block",title:"Clean block"},link:{name:"link",action:function(e){e.drawLink()},className:"fa fa-link",title:"Create Link"},image:{name:"image",action:function(e){e.drawImage()},className:"fa fa-image",title:"Insert Image"},table:{name:"table",action:function(e){e.drawTable()},className:"fa fa-table",title:"Insert Table"},horizontalRule:{name:"horizontal-rule",action:function(e){e.drawHorizontalRule()},className:"fa fa-minus",title:"Insert Horizontal Line"},preview:{name:"preview",action:function(e){e.togglePreview()},className:"fa fa-eye no-disable",title:"Toggle Preview"},"side-by-side":{name:"side-by-side",action:function(e){e.toggleSideBySide()},className:"fa fa-columns no-disable no-mobile",title:"Toggle Side by Side"},fullscreen:{name:"fullscreen",action:function(e){e.toggleFullScreen()},className:"fa fa-arrows-alt no-disable no-mobile",title:"Toggle Fullscreen"},guide:{name:"guide",action:function(e){var t=e.options.markdownGuide;window.open(t)},className:"fa fa-question-circle",title:"Markdown Guide"}},blockStyles:{bold:"**",code:"
