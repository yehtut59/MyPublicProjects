from ultralytics import YOLO




model = YOLO('runs/detect/train/weights/best.pt')

results = model.predict(source='./pred', save=True, conf=0.25)