<?php
$title = 'Site Map';
include('layouts/header.php');?>

<style>
    /* body {
        margin: 0;
        padding: 40px 20px;
        font-family: sans-serif;
        background: #fff;
    } */

    .sitemap-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 50px;
        position: relative;
    }

    .top-node {
        background: #92d5f9;
        color: #000;
        padding: 15px 30px;
        border-radius: 8px;
        font-size: 1.4rem;
        font-weight: bold;
        position: relative;
    }

    /* Vertical line from Home to categories */
    .top-node::after {
        content: '';
        position: absolute;
        bottom: -25px;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 25px;
        background-color: #000;
    }

    .category-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 40px;
        position: relative;
    }

    /* Horizontal line across all categories */
    .category-row::before {
        content: '';
        position: absolute;
        top: -25px;
        left: 0;
        right: 0;
        height: 2px;
        background-color: #000;
        z-index: 0;
    }

    .category {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }

    /* Vertical line from shared top to each category box */
    .category::before {
        content: '';
        position: absolute;
        top: -25px;
        width: 2px;
        height: 25px;
        background-color: #000;
    }

    .category-box {
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: bold;
        margin-bottom: 10px;
        color: #fff;
        position: relative;
    }

    /* Line from category-box to subcategories */
    .category-box::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 10px;
        background-color: #000;
        display: none;
        /* only visible when subcategories exist */
    }

    .subcategory {
        margin: 5px 0;
        padding: 10px 20px;
        border-radius: 6px;
        color: #fff;
        position: relative;
    }

    /* Vertical line connecting subcategories */
    .subcategory:not(:last-child)::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 10px;
        background-color: #000;
    }

    /* Colors */
    .green {
        background: #58d1c9;
    }

    .purple {
        background: #c1a3f8;
    }

    .red {
        background: #f8a1a4;
    }

    .yellow {
        background: #fbe18d;
        color: #000;
    }

    .gray {
        background: #b6b6a7;
        color: #000;
    }

    /* Responsive: MOBILE View */
    @media (max-width: 768px) {
        .category-row {
            flex-direction: column;
            gap: 40px;
        }

        .category-row::before {
            display: none;
        }

        .category::before {
            display: none;
        }

        .category-box::after {
            display: block;
        }
    }
</style>

<div class="about-us sitemap-container">
    <div class="top-node">Karan Telecom</div>
    <div class="category-row">
        <div class="category">
            <div class="category-box green">Home</div>
            <div class="subcategory gray">About Us</div>
            <div class="subcategory gray">Products</div>
            <div class="subcategory gray">Solutions</div>
            <div class="subcategory gray">Contact Us</div>
            <div class="subcategory gray">Request A Quote</div>
        </div>
        <div class="category">
            <div class="category-box green">About Us</div>
            <div class="subcategory gray">Contact Us</div>
        </div>
        <div class="category">
            <div class="category-box green">Products</div>
            <div class="subcategory gray">Printer & Copier</div>
            <div class="subcategory gray">Solutions</div>
            <div class="subcategory gray">Paper Shredders</div>
        </div>
        <div class="category">
            <div class="category-box green">Solutions</div>
            <div class="subcategory gray">Printing Solutions</div>
            <div class="subcategory gray">Commercial Display Solutions</div>
            <div class="subcategory gray">A/V Conferencing Solutions</div>
            <div class="subcategory gray">Wireless Meeting Room Solutions</div>
        </div>
        <div class="category">
            <div class="category-box green">Form</div>
            <div class="subcategory gray">Contact US</div>
            <div class="subcategory gray">Request A Quote</div>
        </div>
    </div>
</div>

<?php include('layouts/footer.php'); ?>