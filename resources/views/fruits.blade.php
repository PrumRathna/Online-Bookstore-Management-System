<table border="1" cellpadding="5">
    <tr>
        <th>Item</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Discount</th>
        <th>Total</th>
    </tr>
    @php $grandTotal = 0; @endphp
    @foreach($data as $row)
        <tr>
            <td>{{ $row['item'] }}</td>
            <td>{{ $row['qty'] }}</td>
            <td>${{ number_format($row['price'], 2) }}</td>
            <td>{{ $row['discount'] * 100 }}%</td>
            <td>${{ number_format($row['total'], 2) }}</td>
        </tr>
        @php $grandTotal += $row['total']; @endphp
    @endforeach
    <tr>
        <td colspan="4" align="right"><strong>Total:</strong></td>
        <td><strong>${{ number_format($grandTotal, 2) }}</strong></td>
    </tr>
</table>