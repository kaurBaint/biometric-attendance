# Domain/Subdomain Support Setup Guide (डोमेन/सबडोमेन सपोर्ट सेटअप गाइड)

## ✅ Changes Completed (पूरे किए गए बदलाव)

### 1. **Database Migration (डेटाबेस माइग्रेशन)**
- `device_ip` field को `ipAddress` से `string` में convert किया
- अब IP और Domain दोनों store हो सकते हैं

### 2. **DeviceConnectionService (नया Service)**
- Domain को IP में automatically resolve करता है
- Connection retry logic (3 attempts)
- Error handling और logging

### 3. **Updated Controllers (अपडेटेड कंट्रोलर)**
- ✅ DeviceController - सभी methods update
- ✅ UserController - सभी methods update  
- ✅ DashboardController - update
- ✅ AttendanceStore Command - update

### 4. **Updated Forms (अपडेटेड फॉर्म)**
- Create Device form में domain support message
- Edit Device form में domain support message
- Placeholder text update

---

## 🚀 Setup Instructions (सेटअप निर्देश)

### Step 1: Run Migration (माइग्रेशन चलाएं)

```bash
cd SHR/SHR
php artisan migrate
```

यह `device_ip` column को string में convert करेगा।

### Step 2: Configure DNS (DNS कॉन्फ़िगर करें)

#### Option A: Local DNS (Local Network के लिए)
अगर devices local network पर हैं:
- Router में static DNS entries add करें
- या `/etc/hosts` (Linux) या `C:\Windows\System32\drivers\etc\hosts` (Windows) में entries add करें

**Example:**
```
192.168.1.10    device1.example.com
192.168.1.11    device2.example.com
```

#### Option B: Public DNS (Internet के लिए)
अगर devices online/remote हैं:
1. Domain provider (GoDaddy, Namecheap, etc.) में A records add करें:
   ```
   device1.yourdomain.com  →  203.0.113.10
   device2.yourdomain.com  →  203.0.113.11
   ```

2. Subdomain setup:
   ```
   Type: A
   Name: device1
   Value: 203.0.113.10
   TTL: 3600
   ```

### Step 3: Port Forwarding (Port Forwarding)

अगर devices remote हैं, router में port forwarding setup करें:

```
External Port: 4370
Internal IP: Device IP (e.g., 192.168.1.10)
Internal Port: 4370
Protocol: TCP
```

### Step 4: Firewall Configuration (फ़ायरवॉल कॉन्फ़िगरेशन)

Device के firewall में port 4370 allow करें:
- Windows Firewall
- Router Firewall
- Cloud provider security groups (AWS, Azure, etc.)

### Step 5: Add Device with Domain (डोमेन के साथ Device Add करें)

1. Admin panel में जाएं
2. Device add/edit करें
3. **Device IP/Domain** field में enter करें:
   - IP: `192.168.1.10`
   - या Domain: `device1.example.com`
   - या Subdomain: `device1.yourdomain.com`

---

## 📝 Usage Examples (उपयोग उदाहरण)

### Example 1: Local Network with Domain
```
Device IP/Domain: device1.local
Resolved to: 192.168.1.10
```

### Example 2: Remote Device with Subdomain
```
Device IP/Domain: device1.company.com
Resolved to: 203.0.113.10 (public IP)
```

### Example 3: Still Using IP (Backward Compatible)
```
Device IP/Domain: 192.168.1.10
Works as before (no resolution needed)
```

---

## 🔧 Technical Details (तकनीकी विवरण)

### How It Works (यह कैसे काम करता है)

1. **Input Validation:**
   - IP address check करता है
   - Domain format check करता है

2. **Domain Resolution:**
   ```php
   $ip = gethostbyname('device1.example.com');
   // Returns: 203.0.113.10
   ```

3. **Connection:**
   - Resolved IP से ZKTeco device से connect होता है
   - Port 4370 use होता है (standard ZKTeco port)

4. **Error Handling:**
   - Domain resolve नहीं होने पर error message
   - Connection fail होने पर retry (3 attempts)
   - Detailed error logging

---

## ⚠️ Important Notes (महत्वपूर्ण नोट्स)

### 1. **DNS Resolution Time (DNS रिज़ॉल्यूशन समय)**
- Domain resolve करने में time लग सकता है
- First connection slow हो सकता है
- Resolved IP cache नहीं होता (हर बार resolve होता है)

### 2. **Network Requirements (नेटवर्क आवश्यकताएं)**
- Server से device तक network connectivity चाहिए
- Port 4370 open होना चाहिए
- DNS server accessible होना चाहिए

### 3. **Security (सुरक्षा)**
- Public IPs expose न करें बिना firewall के
- VPN use करें remote devices के लिए
- Strong passwords use करें

### 4. **Backward Compatibility (पिछली संगतता)**
- Old IP addresses अभी भी काम करेंगे
- Migration automatic है
- कोई breaking changes नहीं

---

## 🐛 Troubleshooting (समस्या निवारण)

### Problem: Domain resolve नहीं हो रहा

**Solution:**
```bash
# Test DNS resolution
nslookup device1.example.com
# या
ping device1.example.com
```

### Problem: Connection timeout

**Solution:**
1. Check firewall rules
2. Verify port 4370 open है
3. Check device IP/domain correct है
4. Network connectivity test करें

### Problem: Migration error

**Solution:**
```bash
# Check current column type
php artisan tinker
>>> Schema::getColumnType('devices', 'device_ip');

# If needed, manual migration
php artisan migrate:rollback
php artisan migrate
```

---

## 📊 Testing (टेस्टिंग)

### Test Domain Resolution:
```php
use App\Services\DeviceConnectionService;

$ip = DeviceConnectionService::resolveToIp('device1.example.com');
echo $ip; // Should show resolved IP
```

### Test Connection:
```php
$result = DeviceConnectionService::testConnection('device1.example.com', 4370);
if ($result['success']) {
    echo "Connection successful!";
} else {
    echo "Error: " . $result['error'];
}
```

---

## ✅ Checklist (चेकलिस्ट)

- [ ] Migration run की
- [ ] DNS entries configured
- [ ] Port forwarding setup (if remote)
- [ ] Firewall rules configured
- [ ] Device add किया domain के साथ
- [ ] Connection test successful
- [ ] Attendance data fetch हो रहा है

---

## 📞 Support (सहायता)

अगर कोई issue है:
1. Logs check करें: `storage/logs/laravel.log`
2. DNS resolution test करें
3. Network connectivity verify करें
4. Error messages check करें

---

**Status:** ✅ Ready to Use
**Version:** 1.0
**Last Updated:** 2024

