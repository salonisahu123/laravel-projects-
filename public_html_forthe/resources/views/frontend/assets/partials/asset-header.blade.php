@extends('frontend.layouts.app')

@section('title','Hospitality Asset Exchange')

@section('content')

<style>
    
    .asset-top-navigation{

    width:100%;

    background:#17362f;

    border-bottom:6px solid #ece5d4;

    position:relative;

    z-index:10;

}

.asset-nav-container{

    max-width:1500px;

    margin:auto;

}

.asset-nav-container ul{

    margin:0;
    padding:0;

    list-style:none;

    display:flex;

    justify-content:center;

    align-items:center;

    gap:48px;

    height:74px;

}

.asset-nav-container ul li a{

    display:flex;

    align-items:center;

    height:74px;

    text-decoration:none;

    color:#939b93;

    font-size:22px;

    font-weight:600;

    position:relative;

    transition:.35s;

}

.asset-nav-container ul li a:hover{

    color:#fff;

}

.asset-nav-container ul li a.active{

    color:#fff;

}

.asset-nav-container ul li a::after{

    content:"";

    position:absolute;

    left:50%;

    bottom:0;

    transform:translateX(-50%);

    width:0;

    height:3px;

    background:#fff;

    transition:.35s;

}

.asset-nav-container ul li a:hover::after,
.asset-nav-container ul li a.active::after{

    width:100%;

}
</style>
<div class="asset-top-navigation">

    <div class="asset-nav-container">

        <ul>

            <li>
                <a href="javascript:void(0)" class="active">
                    Browse Assets
                </a>
            </li>

            <li>
                <a href="javascript:void(0)">
                    Package Deals
                </a>
            </li>

            <li>
                <a href="javascript:void(0)">
                    Sell an Asset
                </a>
            </li>

            <li>
                <a href="javascript:void(0)">
                    Looking to Buy
                </a>
            </li>

            <!-- <li>
                <a href="javascript:void(0)">
                    Project Matcher
                </a>
            </li> -->

            <li>
                <a href="javascript:void(0)">
                    Verification & Inspection
                </a>
            </li>

        </ul>

    </div>

</div>

@endsection