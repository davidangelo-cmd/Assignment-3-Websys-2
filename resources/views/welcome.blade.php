<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Personal Information</title>

<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    padding: 20px;
}

.container {
    max-width: 700px;
    margin: auto;
    background-color: white;
    padding: 30px;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.image img {
    width: 100px;
    height: 100px;
    border-radius: 8px;
    object-fit: cover;
    border: 2px solid #000;
}

h1 {
    font-size: 32px;
    margin-bottom: 5px;
}

.sub-title {
    font-size: 14px;
}

h2 {
    background-color: #6a6a6a;
    color: #fff;
    padding: 10px;
    margin: 25px 0 15px;
    font-size: 16px;
    border-radius: 3px;
}

.personal-info .sub-info {
    display: flex;
    margin-bottom: 8px;
    font-size: 14px;
}

.label {
    width: 140px;
    font-weight: bold;
}

.objectives {
    font-size: 14px;
    line-height: 1.6;
}

.entry {
    margin-bottom: 15px;
    padding-left: 15px;
    border-left: 2px solid #000;
}

.skills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.skill {
    background-color: #e8e8e8;
    padding: 6px 12px;
    border-radius: 3px;
    font-size: 13px;
}
</style>
</head>

<body>
@php
$age = 29;
$image = 'images/image.png';
$name = 'Angelo David';
$phone = '09661586380';
$email = 'davidangelo259@gmail.com';
$address = 'Amanoaoac Mapandan, Pangasinan';
$birthday = 'November 28, 1996';
$gender = 'Male';
$nationality = 'Filipino';
$subTitle = 'IT Student';

$skills = ['HTML', 'CSS', 'MS OFFICE'];

$yearEs = '2007-2008';
$schoolEs = 'Mapandan Central School';
$yearHs = '2016-2018';
$schoolHs = 'Mapandan National Highschool Senior High';

$experience1 = ['Operation staff handling admin tasks'];

$objectives = "To gain practical experience in information technology while developing strong technical, problem-solving, and analytical skills, and contributing effectively to organizational goals.";
@endphp

<div class="container">

<div class="header">
    <div class="image">
        <img src="{{ $image }}">
    </div>
    <div>
        <h1>{{ $name }}</h1>
        <div class="sub-title">{{ $subTitle }}</div>
    </div>
</div>

<div class="personal-info">
    <div class="sub-info"><span class="label">Phone:</span>{{ $phone }}</div>
    <div class="sub-info"><span class="label">Email:</span>{{ $email }}</div>
    <div class="sub-info"><span class="label">Address:</span>{{ $address }}</div>
    <div class="sub-info"><span class="label">Date of Birth:</span>{{ $birthday }}</div>
    <div class="sub-info">
        <span class="label">Age:</span>
        @if($age <= 24)
            <span style="color:red;font-weight:bold;">Duapulo ket maysa</span>
        @elseif($age <= 29)
            <span style="color:red;font-weight:bold;">Dalawamput siyam</span>
        @else
            <span style="font-weight:bold;">Duamplo tan sakey</span>
        @endif
    </div>
    <div class="sub-info"><span class="label">Gender:</span>{{ $gender }}</div>
    <div class="sub-info"><span class="label">Nationality:</span>{{ $nationality }}</div>
</div>

<h2>Objectives</h2>
<div class="objectives">{{ $objectives }}</div>

<h2>Education</h2>
<div class="entry">
    <div>{{ $yearEs }}</div>
    <div>{{ $schoolEs }}</div>
</div>
<div class="entry">
    <div>{{ $yearHs }}</div>
    <div>{{ $schoolHs }}</div>
</div>

<h2>Experience</h2>
<div class="entry">
    <strong>January 2019 – 2GO Express Inc.</strong>
    <ul>
        @foreach($experience1 as $exp)
            <li>{{ $exp }}</li>
        @endforeach
    </ul>
</div>

<h2>Skills</h2>
<div class="skills">
    @foreach($skills as $skill)
        <span class="skill">{{ $skill }}</span>
    @endforeach
</div>

</div>
</body>
</html>
