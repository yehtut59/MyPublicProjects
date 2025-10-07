from ultralytics import YOLO
import matplotlib.pyplot as plt

# Load model
model = YOLO("yolov8n.pt")

# Train the model with strong built-in augmentations
results = model.train(
    data="data.yaml",
    batch=16,
    lr0=0.01,
    optimizer='SGD',
    device='cpu',
    epochs=50,
    imgsz=640,
    degrees=10,
    flipud=0.0,
    fliplr=0.0,
    hsv_h=0.005,
    hsv_s=0.5,
    hsv_v=0.3,
)

# metrics = model.val(data="data.yaml")  # Validation on test set

# # Check if mAP50 > 0.7 (good threshold)
# if metrics.box.map50 > 0.7:
#     print("✅ Model is GOOD (mAP50 =", round(metrics.box.map50, 2), ")")
# else:
#     print("❌ Model is POOR (mAP50 =", round(metrics.box.map50, 2), ")")

