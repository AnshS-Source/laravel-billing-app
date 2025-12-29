@extends('layout.app')

@section('content')
<h1>Create Invoice</h1>

<form method="POST" action="/invoice/store">
    @csrf

    <label>Customer Name</label>
    <input type="text" placeholder="Enter customer name">

    <label>Invoice Date</label>
    <input type="date">

    <label>Total Amount</label>
    <input type="number" placeholder="Total amount">

    <button type="submit">Save Invoice</button>
</form>
@endsection
