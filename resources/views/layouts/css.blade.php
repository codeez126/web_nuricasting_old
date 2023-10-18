<style>
    .ml-auto {
        margin-left: auto;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .date {
        background: #bbbaba;
        border: none;
        height: 24px;
        padding: 20px;
        border-radius: 14px;
    }

    .modal-backdrop.fade.in {
        background: transparent;
    }

    .modal-backdrop {
        opacity: 0 !important;
    }

    .save {
        padding: 6px 40px;
        font-size: 25px;
        color: #fff;
        background: #000;
    }

    .price {
        padding: 6px 20px;
        font-size: 25px;
        color: #000;
        background: #fff;
        width: 50%;
        border: 1px white solid;

    }

    select {
        background-color: #bbbaba !important;
    }

    .notifyTo {
        font-size: 25px;
        font-weight: 800;
        padding-right: 15px;
    }

    .user_detail {
        font-size: 20px;
        font-weight: 700;
    }

    .uer_title_btn {
        background-color: #fff;
        padding: 10px 50px;
        border-radius: 30px;
        border: none;
    }

    .checks {
        font-size: 45px;
        padding-left: 25px;
        display: flex;
        padding-right: 25px;
    }

    .nav-pills>li {
        float: none;
        display: inline-block !important;
    }

    /* .navbar-nav>li.active>a,
    .navbar-nav>li.active>a:focus,
    .navbar-nav>li.active>a:hover {
        color: #fff;
        background-color: #548970 !important;
    } */

    .sub-nav>li.active>a,
    .sub-nav>li.active>a:focus,
    .sub-nav>li.active>a:hover {
        color: #fff;
        background-color: #548970 !important;
    }

    a {
        color: #000 !important;
        text-decoration: none;
        font-size: 18px;
        font-weight: 600;
    }

    .nav>li>a {
        position: relative;
        display: block;
        padding: 12px 50px !important;
    }

    .card {
        border: 1px solid #bbbaba;
        background-color: #bbbaba;
        border-radius: 20px;

    }

    .mt-30 {
        margin-top: 30px;
    }

    .card-body {
        padding: 0px;
    }

    .light_background {
        background-color: #bbbaba;
        border-radius: 12px;
        margin-right: 5px;
    }

    .navbar-nav>li.active {
        background-color: #000;
        border-radius: 12px;
    }

    .navbar-nav>li.active>a {
        color: white !important;
    }

    .nav-pills>li.active>a,
    .nav-pills>li.active>a:focus,
    .nav-pills>li.active>a:hover {
        color: #fff !important;
        background-color: #000;
        border-radius: 12px;
    }

    .btn {
        color: #fff !important;
        font-size: 18px;
        font-weight: 600;
    }

    .cirlce {
        width: 100px;
        height: 100px;
        border: 3px #e8e8e8 solid;
        border-radius: 50%;
        overflow: hidden;
        margin-left: 15px;
        margin-right: 15px;
    }

    .loader {
        border: 16px solid #f3f3f3;
        border-radius: 50%;
        border-top: 16px solid #000;
        width: 120px;
        height: 120px;
        left: 45%;
        top: 40%;
        z-index: 1;
        position: fixed;
        -webkit-animation: spin 2s linear infinite;
        /* Safari */
        animation: spin 2s linear infinite;

    }

    /* Safari */
    @-webkit-keyframes spin {
        0% {
            -webkit-transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(360deg);
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Position text in the middle of the page/image */
    .bg-text {
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/opacity/see-through */
        color: white;
        font-weight: bold;
        position: absolute;
        top: 50%;
        left: 50%;
        height: 100%;
        transform: translate(-50%, -50%);
        z-index: 2;
        width: 100%;
        padding: 20px;
        text-align: center;
        display: none;
    }

    .rtl-label {
        direction: rtl;
    }

    .collapsible {
        background-color: transparent !important;
        color: #444;
        cursor: pointer;
        padding: 5px;
        margin-left: auto;
        width: auto;
        border: 1px solid #444;
        text-align: left;
        outline: none;
        font-size: 15px;
        border-radius: 5px;
    }

    .card-custom {
        border: none;
        border-radius: unset
    }

    .text-modal {
        float: right;
        padding: 15px;
    }

    .text-modal-head {
        font-weight: 600;
        margin-left: 10px;
    }




    /* webkit solution */
    ::-webkit-input-placeholder {
        text-align: right;
        color: #000 !important;
    }

    /* mozilla solution */
    input:-moz-placeholder {
        text-align: right;
        color: #000 !important;
    }

    .btns ::-webkit-input-placeholder {
        text-align: center !important;
        color: #000 !important;
    }

    input[type='text'] {
        text-align: right;
    }

    input[type='text']:focus {
        text-align: right;
    }

    .input {
        background-color: #bbbaba;
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }

    @media screen and (max-width: 500px) {
        .nav>li>a {
            position: relative;
            display: block;
            padding: 12px 32px !important;
        }

        .nav>li {
            margin-bottom: 10px
        }

        .mobileUserView {
            text-align: end;
            margin-bottom: 20px;
        }

        .cirlce {
            display: inline-block;
        }

        .mobileUserDetail {
            padding-right: 30px;
        }

        .btns ::-webkit-input-placeholder {
            text-align: right !important;
            color: #000 !important;
        }

        select {
            text-align: right !important;
        }

        .mobileUserBtn {
            text-align: center !important;
        }
    }

    .fade:not(.show) {
        opacity: 1;
    }

    .modal {
        top: 40% !important;
    }

    .modal-header {
        padding: 2rem 1rem 1rem 1rem !important;

    }

    .modal-footer>btn {
        color: #000 !important;
    }

    .delIcon {
        text-align: end;
    }

    .dark_background {
        background-color: #000;
        border-radius: 12px;
        margin-right: 5px;
    }

    .opt {
        background: #fff;
    }

    ul,
    li {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .ms-options-wrap>button:focus,
    .ms-options-wrap>button {
        width: 100%;
        border: none;
    }

    .ms-options-wrap>.ms-options>ul input[type="checkbox"] {
        margin-right: 5px;
    }

    .ms-selectall {
        margin-left: 15px;
    }

    .ms-search>input {
        width: 100%;
        text-align: center;
        margin-top: 5px;
        background: #f0f0f0;
        border: none;
    }

    .dropdown_cities>.ms-options-wrap>.ms-options>ul>li>label {
        padding-left: 0px !important;
    }

    .dropdown_cities>.ms-options-wrap>button {
        background-color: #bbbaba;
        padding: 0.375rem 0.75rem;
        border-radius: 0.25rem;
        border: 1px solid #ced4da;
    }

    .onLine {
        display: inline-flex;
    }
</style>
