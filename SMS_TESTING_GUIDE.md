
```bash
php artisan sms:test 09123456789
```

### Test Reservation SMS
```bash
php artisan sms:test 09123456789 --reservation
```

### Test Batch Ready Notification
```bash
php artisan sms:test 09123456789 --batch-ready
```

### Test Pickup Reminder SMS
```bash
php artisan sms:test 09123456789 --pickup-reminder
```

### Run Scheduled Pickup Reminder Scan (manual)
```bash
php artisan reservation:remind-pickup --dry-run
```

Alert: 
```bash
php artisan batch:alert grafting CAC03 Cacao --message="Batch CAC03 • Cacao is ready for grafting"
```

```bash
php artisan batch:alert market MNG01 Mango --message="Batch MNG01 • Mango is ready for market"
```

```bash
php artisan batch:alert space MNG05 Mango --message="Batch MNG05 • Mango has 10 new spaces available for planting"
```
