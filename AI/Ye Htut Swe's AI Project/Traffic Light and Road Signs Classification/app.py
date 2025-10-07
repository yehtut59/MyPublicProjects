from flask import Flask, render_template, request
import os
import shutil
from ultralytics import YOLO

app = Flask(__name__)

@app.route('/')
def home():
    return render_template("index.html")

@app.route('/submit', methods=['POST'])
def submit():
    file = request.files['image']
    
    # Save uploaded image
    upload_path = os.path.join(app.root_path, 'upload', file.filename)
    file.save(upload_path)
    
    # Run YOLOv8 prediction
    model = YOLO('runs/detect/train/weights/best.pt')
    results = model.predict(source=upload_path, save=True, conf=0.25)
    
    # Get the output path of the result
    predict_folder = results[0].save_dir  # e.g. runs/detect/predictX
    result_filename = file.filename  # Same name as input file
    result_image_path = os.path.join(predict_folder, result_filename)

    # Save into static folder
    # static_output_path = os.path.join(app.root_path, result_image_path)

    static_folder = os.path.join(app.root_path, 'static')
    result_static_path = os.path.join(static_folder, file.filename)

    # Copy YOLO result image to static
    shutil.copy(result_image_path, result_static_path)
    return render_template("result.html", image_path="/static/"+ file.filename)

if __name__ == '__main__':
    app.run(debug=True)
