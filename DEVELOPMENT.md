# แนวทางพัฒนา (Starter Standards)

ใช้เป็นแนวทางเมื่อขยายโปรเจกต์จากโครงตั้งต้นนี้ — เน้น **performance ดี**, **โครงสร้างดี**, **โค้ดเป็นระเบียบ**.

---

## 1. Performance

- **Database**
  - ใช้ `with()` / `load()` เพื่อ eager load relation — เลี่ยง N+1
  - ใช้ `select()` เฉพาะคอลัมน์ที่ต้องใช้เมื่อ query ใหญ่
  - สร้าง index ให้คอลัมน์ที่ใช้ค้นหา/เรียง/join
- **การตอบสนอง**
  - ไม่โหลดข้อมูลเกินจำเป็น (เช่น ไม่ดึง all() ถ้าแค่ count หรือ paginate)
  - ใช้ pagination สำหรับ list ที่อาจยาว
- **Cache**
  - ใช้ cache เฉพาะข้อมูลที่คำนวณหนักและเปลี่ยนไม่บ่อย
  - กำหนด TTL และล้าง cache ตอนอัปเดตข้อมูลที่เกี่ยวข้อง

---

## 2. โครงสร้างโค้ด

- **Controller**
  - เก็บให้บาง — logic ที่ซับซ้อนย้ายไป Service หรือ Model
  - ใช้ Form Request สำหรับ validation ที่ยาว
- **Model**
  - ใส่ relation, scope, accessor ใน Model ไม่กระจายไปที่ Controller
  - ตั้งชื่อ method ให้สื่อความหมาย (เช่น `scopeActive`, `getStatusLabelAttribute`)
- **Route**
  - กลุ่ม route ที่ต้อง auth ไว้ใน `middleware('auth')`
  - ตั้งชื่อ route (`->name('...')`) ให้สม่ำเสมอ (เช่น `resource` + name)
- **View**
  - ใช้ layout เดียว (หรือแยกตามความจำเป็น) ไม่ซ้อน folder โดยไม่จำเป็น
  - ใช้ component ที่มีอยู่แล้วใน `resources/views/components` ก่อนสร้างใหม่

---

## 3. ความเป็นระเบียบ

- **Naming**
  - ตัวแปร/ฟังก์ชัน: camelCase
  - คลาส/ไฟล์: PascalCase
  - ตาราง/คอลัมน์: snake_case
- **ภาษา**
  - ชื่อคลาส/เมธอด/ตัวแปรเป็นภาษาอังกฤษ
  - ข้อความที่แสดงต่อผู้ใช้ (รวมข้อความใน view) ใช้ไฟล์ lang เมื่อต้องการหลายภาษา
- **ความซ้ำซ้อน**
  - logic ที่ใช้ซ้ำดึงไป Helper, Service หรือ trait
  - ไม่ copy-paste block โค้ดยาว — สร้าง method/component แทน
- **Comment**
  - เขียนเมื่อ logic ไม่ตรงไปตรงมาหรือมีข้อจำกัดสำคัญ
  - หลีกเลี่ยง comment อธิบายสิ่งที่อ่านจากชื่อเมธอด/ตัวแปรได้แล้ว

---

## 4. Security

- ใช้ `@csrf` ในฟอร์ม
- ตรวจสิทธิ์ด้วย policy หรือ `authorize()` / `@can` ให้ครบจุดที่เข้าถึงข้อมูลสำคัญ
- ไม่ส่ง password กลับใน JSON และใช้ `$hidden` ใน Model
- ใช้ throttle กับ route login (ในโครงตั้งต้นตั้งไว้แล้ว)

---

ถ้าต้องการให้ AI หรือทีมช่วยเขียนโค้ดต่อ แนะนำให้อ้างอิงไฟล์นี้เพื่อให้สไตล์และมาตรฐานสอดคล้องกับโครงตั้งต้น (performance ดี โครงสร้างดี โค้ดเป็นระเบียบ)
