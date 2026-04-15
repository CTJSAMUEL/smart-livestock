#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>
#include <SPI.h>
#include <MFRC522.h>
#define SS_PIN D2
#define RST_PIN D1
MFRC522 rfid(SS_PIN, RST_PIN);
const char* ssid = "YOUR_WIFI";
const char* password = "YOUR_PASSWORD";
String server = "http://192.168.1.100/server/animal.php?tagId=";
void setup() {
  Serial.begin(115200);
  SPI.begin();
  rfid.PCD_Init();
  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(1000);
    Serial.println("Connecting...");
  }
  Serial.println("WiFi Connected");
}
void loop() {
  if (!rfid.PICC_IsNewCardPresent() || !rfid.PICC_ReadCardSerial()) {
    return;
  }
  String tagId = "";
  for (byte i = 0; i < rfid.uid.size; i++) {
    tagId += String(rfid.uid.uidByte[i], HEX);
  }
  tagId.toUpperCase();
  Serial.println("Tag: " + tagId);
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;

    String url = server + tagId;
    http.begin(url);

    int httpCode = http.GET();

    if (httpCode > 0) {
      String payload = http.getString();
      Serial.println(payload);
    } else {
      Serial.println("Error in request");
    }

    http.end();
  }

  delay(3000);
}