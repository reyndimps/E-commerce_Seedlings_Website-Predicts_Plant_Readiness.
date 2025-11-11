import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestRegressor, RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.preprocessing import LabelEncoder
from sklearn.metrics import mean_squared_error, r2_score, accuracy_score, classification_report
import joblib
import matplotlib.pyplot as plt
import seaborn as sns

print("✓ Libraries imported successfully")


def load_dataset(file_path=None):
    """
    Load the plant readiness dataset from CSV
    
    📥 HOW TO UPLOAD CSV FILE (Choose one method):
    
    METHOD 1: Drag and Drop (Easiest!)
    ------------------------------------
    1. Look at the left sidebar in Colab
    2. Click the 📁 "Files" icon (folder icon)
    3. Drag your CSV file from your computer into the Colab file browser
    4. The file will appear in /content/ directory
    5. Run this cell - it will auto-detect your file!
    
    METHOD 2: Upload Button
    ------------------------
    1. Run the upload code below
    2. Click "Choose Files" button
    3. Select your CSV file
    4. The file will be uploaded automatically
    
    METHOD 3: Google Drive
    ------------------------
    1. Upload CSV to your Google Drive
    2. Mount Google Drive in Colab
    3. File will be in /content/drive/MyDrive/
    """
    import os
    from google.colab import files

    # If no path provided, search common locations
    if file_path is None:
        # First, check if user wants to upload via button
        print("📁 Searching for CSV files...")
        
        # Search in common locations
        possible_paths = [
            'plant_readiness_dataset.csv',  # Current directory
            '/content/plant_readiness_dataset.csv',  # Drag-and-drop location
            '/content/drive/MyDrive/plant_readiness_dataset.csv',  # Google Drive
            './plant_readiness_dataset.csv',  # Explicit current directory
        ]

        # Try each path
        for path in possible_paths:
            if os.path.exists(path):
                file_path = path
                print(f"✓ Found CSV file at: {file_path}")
                break

        # If still not found, search for ANY CSV files
        if file_path is None:
            print("\n📂 Searching all directories for CSV files...")
            
            csv_files = []
            
            # Check current directory
            if os.path.exists('.'):
                current_files = [f for f in os.listdir('.') if f.endswith('.csv')]
                if current_files:
                    csv_files.extend([(f, './' + f) for f in current_files])
                    print(f"   📄 Found in current directory: {current_files}")

            # Check /content/ (where drag-and-drop files go)
            if os.path.exists('/content'):
                content_files = [f for f in os.listdir('/content') if f.endswith('.csv')]
                if content_files:
                    csv_files.extend([(f, '/content/' + f) for f in content_files])
                    print(f"   📄 Found in /content/: {content_files}")

            # If CSV files found, let user choose
            if csv_files:
                print(f"\n✅ Found {len(csv_files)} CSV file(s)!")
                print("\n📋 Available CSV files:")
                for i, (filename, fullpath) in enumerate(csv_files, 1):
                    print(f"   {i}. {filename} ({fullpath})")
                
                # Auto-select if only one file
                if len(csv_files) == 1:
                    file_path = csv_files[0][1]
                    print(f"\n✓ Auto-selected: {csv_files[0][0]}")
                else:
                    # Use first file found (user can modify if needed)
                    file_path = csv_files[0][1]
                    print(f"\n✓ Using first file: {csv_files[0][0]}")
                    print(f"💡 To use a different file, specify: df = load_dataset('{csv_files[1][1] if len(csv_files) > 1 else ''}')")
            else:
                # No CSV files found - offer upload option
                print("\n❌ No CSV files found in Colab.")
                print("\n📥 OPTIONS TO UPLOAD:")
                print("   1. DRAG & DROP: Use the 📁 Files sidebar → drag CSV file into Colab")
                print("   2. UPLOAD BUTTON: Run the code below to upload via button")
                print("   3. MANUAL PATH: Specify file path manually")
                print("\n💡 After uploading, run this cell again!")
                
                # Offer upload option
                upload_choice = input("\n❓ Upload CSV file now? (y/n): ").strip().lower()
                if upload_choice == 'y':
                    print("\n📤 Click 'Choose Files' button below to upload:")
                    uploaded = files.upload()
                    if uploaded:
                        # Get the uploaded file name
                        uploaded_file = list(uploaded.keys())[0]
                        file_path = f'/content/{uploaded_file}'
                        print(f"✓ File uploaded: {uploaded_file}")
                    else:
                        print("❌ No file uploaded. Please try again.")
                        return None
                else:
                    print("\n💡 To upload later:")
                    print("   - Drag & drop CSV into Colab's file browser (left sidebar)")
                    print("   - Or run: from google.colab import files; files.upload()")
                    return None

    try:
        # Load the dataset
        df = pd.read_csv(file_path)
        print(f"\n✅ Dataset loaded successfully!")
        print(f"   📁 File: {file_path}")
        print(f"   📊 Records: {len(df)}")
        print(f"   📋 Columns: {len(df.columns)}")
        print(f"   📝 Column names: {list(df.columns)}")
        print(f"\n📊 Dataset Info:")
        print(df.info())
        print(f"\n📈 First 5 rows:")
        display(df.head())
        print(f"\n📉 Statistical Summary:")
        print(df.describe())

        # Check for missing values
        missing = df.isnull().sum()
        if missing.any():
            print(f"\n⚠️ Missing values found:")
            print(missing[missing > 0])
        else:
            print(f"\n✓ No missing values")

        return df
    except FileNotFoundError:
        print(f"❌ Error: CSV file not found at: {file_path}")
        print("💡 Make sure the file is uploaded to Colab and the path is correct.")
        return None
    except Exception as e:
        print(f"❌ Error loading dataset: {str(e)}")
        print(f"💡 Check that the file is a valid CSV file.")
        return None

# ============================================================================
# STEP 2: LOAD DATASET (Drag & Drop or Upload)
# ============================================================================
"""
📥 UPLOAD YOUR CSV FILE:

EASIEST METHOD - Drag & Drop:
1. Look at the left sidebar in Colab (📁 Files icon)
2. Drag your CSV file from your computer into the file browser
3. The file will appear in /content/ directory
4. Run this cell - it will find your file automatically!

ALTERNATIVE - Upload Button:
Run: from google.colab import files; files.upload()
Then click "Choose Files" button

After uploading, run the cell below:
"""

# Load the dataset (auto-detects drag-and-drop files)
df = load_dataset()

# If auto-detection didn't work, you can specify the file path manually:
# df = load_dataset('/content/your_file_name.csv')


def preprocess_data(df):
    """
    Prepare data for training:
    - Encode categorical variables (Seed_Type, Soil_Type)
    - Handle missing values
    - Create feature matrix (X) and target variable (y)

    NOTE: Height is NOT predicted - we use actual measurements from progress records.
    The model only predicts READINESS based on Age, Seed, Soil, and ACTUAL Height.
    """
    if df is None:
        return None, None, None

    # Create a copy to avoid modifying original
    data = df.copy()

    # Handle missing fertilizer values (empty strings)
    data['Fertilizer'] = data['Fertilizer'].fillna('None')
    data['Fertilizer'] = data['Fertilizer'].replace('', 'None')

    # Initialize label encoders
    le_seed = LabelEncoder()
    le_soil = LabelEncoder()

    # Encode categorical features
    data['Seed_Type_Encoded'] = le_seed.fit_transform(data['Seed_Type'])
    data['Soil_Type_Encoded'] = le_soil.fit_transform(data['Soil_Type'])

    # Feature matrix for READINESS prediction: Age, Seed, Soil, ACTUAL Height
    # We use actual height measurements from the Plant Progress records
    X = data[['Age_Weeks', 'Seed_Type_Encoded', 'Soil_Type_Encoded', 'Avg_Height_in']].values

    # Target variable: Ready to sell or not
    y = data['Ready_to_Sell'].values

    print("✓ Data preprocessing completed")
    print(f"✓ Features shape: {X.shape} (Age, Seed, Soil, Height)")
    print(f"✓ Seed types: {list(le_seed.classes_)}")
    print(f"✓ Soil types: {list(le_soil.classes_)}")
    print(f"✓ Ready to sell distribution: Not Ready={np.bincount(y.astype(int))[0]}, Ready={np.bincount(y.astype(int))[1]}")

    return X, y, (le_seed, le_soil, data)

# Preprocess the data
X, y, encoders = preprocess_data(df)
le_seed, le_soil, processed_df = encoders

# ============================================================================
#                           CELL 4: Train-Test Split
# ============================================================================
def split_data(X, y, test_size=0.2, random_state=42):
    """
    Split data into training and testing sets
    """
    X_train, X_test, y_train, y_test = train_test_split(
        X, y, test_size=test_size, random_state=random_state
    )

    print(f"✓ Data split completed")
    print(f"  Training set: {len(X_train)} samples ({(1-test_size)*100:.0f}%)")
    print(f"  Testing set: {len(X_test)} samples ({test_size*100:.0f}%)")

    return X_train, X_test, y_train, y_test

# Split the data
X_train, X_test, y_train, y_test = split_data(X, y)

# ============================================================================
#                      CELL 5: Train Random Forest Models
# ============================================================================

def train_model(X_train, y_train):
    """
    Train Random Forest Classifier for plant readiness prediction

    Features: Age (Weeks), Seed Type, Soil Type, ACTUAL Height (inches)
    Target: Ready to Sell (Yes/No)

    NOTE: We use ACTUAL height from progress records, not predicted height.
    This makes the model practical for real nursery operations where
    staff measure and record actual plant heights.
    """
    print("🌲 Training Random Forest Readiness Model...")

    # Readiness Prediction (Classification)
    # Features: Age_Weeks, Seed_Type, Soil_Type, Avg_Height_in (ACTUAL)
    rf_model = RandomForestClassifier(
        n_estimators=100,
        max_depth=10,
        min_samples_split=2,
        min_samples_leaf=1,
        random_state=42,
        n_jobs=-1
    )
    rf_model.fit(X_train, y_train)
    print("✓ Readiness model trained successfully")
    print("✓ Features: Age, Seed Type, Soil Type, Height (from actual measurements)")

    return rf_model

# Train the model
rf_model = train_model(X_train, y_train)

# ============================================================================
#                           CELL 7: Visualization
# ============================================================================

def visualize_results(y_test, y_pred, rf_model, X_test):
    """
    Create visualizations for model performance
    """
    from sklearn.metrics import confusion_matrix
    import seaborn as sns

    fig, axes = plt.subplots(1, 2, figsize=(15, 6))

    # 1. Confusion Matrix
    cm = confusion_matrix(y_test, y_pred)
    sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', ax=axes[0],
                xticklabels=['Not Ready', 'Ready'],
                yticklabels=['Not Ready', 'Ready'])
    axes[0].set_xlabel('Predicted', fontsize=12)
    axes[0].set_ylabel('Actual', fontsize=12)
    axes[0].set_title('Confusion Matrix - Readiness Classification', fontsize=14, fontweight='bold')

    # 2. Feature Importance
    feature_names = ['Age (Weeks)', 'Seed Type', 'Soil Type', 'Height (inches)']
    importance = rf_model.feature_importances_
    colors = ['#3498db', '#2ecc71', '#f39c12', '#e74c3c']
    axes[1].barh(feature_names, importance, color=colors, edgecolor='black', alpha=0.8)
    axes[1].set_xlabel('Importance', fontsize=12)
    axes[1].set_title('Feature Importance - What Matters for Readiness?', fontsize=14, fontweight='bold')
    axes[1].grid(True, alpha=0.3, axis='x')

    # Add percentage labels
    for i, (name, imp) in enumerate(zip(feature_names, importance)):
        axes[1].text(imp + 0.01, i, f'{imp*100:.1f}%', va='center', fontsize=10)

    plt.tight_layout()
    plt.show()

    print("✓ Visualizations generated")
    print(f"\n📊 Key Insight:")
    max_idx = np.argmax(importance)
    print(f"   Most important factor: {feature_names[max_idx]} ({importance[max_idx]*100:.1f}%)")

# Generate visualizations
visualize_results(y_test, y_pred, rf_model, X_test)

# ============================================================================
#                        CELL 8: Prediction Function
# ============================================================================

def predict_plant_readiness(seed_type, age_weeks, soil_type, height_in):
    """
    Predict if plant is ready to sell based on actual measurements

    IMPORTANT: This function requires ACTUAL height from progress records.
    In your Laravel system, height comes from the Plant Progress page where
    staff record actual measurements.

    Parameters:
    - seed_type: str (e.g., 'Mango', 'Avocado', 'Cacao', etc.)
    - age_weeks: int (age in weeks, calculated from date_planted)
    - soil_type: str (e.g., 'Loam Soil', 'Sandy Soil', 'Clay Soil', 'Silty Soil')
    - height_in: float (REQUIRED - actual measured height in inches)

    Returns:
    - dict with prediction results
    """
    try:
        # Validate height input
        if height_in is None or height_in <= 0:
            return {
                'error': 'Height measurement is required. Please record plant height in the Plant Progress page first.'
            }

        # Encode inputs
        seed_encoded = le_seed.transform([seed_type])[0]
        soil_encoded = le_soil.transform([soil_type])[0]

        # Create feature vector for readiness prediction (Age, Seed, Soil, Height)
        X_input = np.array([[age_weeks, seed_encoded, soil_encoded, height_in]])

        # Predict readiness using ACTUAL height
        readiness_prob = rf_model.predict_proba(X_input)[0]
        is_ready = rf_model.predict(X_input)[0]

        # Get stage description and care instructions from dataset
        matching_records = processed_df[
            (processed_df['Seed_Type'] == seed_type) &
            (processed_df['Age_Weeks'] == age_weeks) &
            (processed_df['Soil_Type'] == soil_type)
        ]

        if not matching_records.empty:
            stage = matching_records.iloc[0]['Stage_Description']
            care = matching_records.iloc[0]['Care_Instructions']
            fertilizer = matching_records.iloc[0]['Fertilizer']
        else:
            # Find closest match by age
            closest = processed_df[
                (processed_df['Seed_Type'] == seed_type) &
                (processed_df['Soil_Type'] == soil_type)
            ]
            if not closest.empty:
                closest = closest.iloc[(closest['Age_Weeks'] - age_weeks).abs().argsort()[:1]]
                stage = closest.iloc[0]['Stage_Description']
                care = closest.iloc[0]['Care_Instructions']
                fertilizer = closest.iloc[0]['Fertilizer']
            else:
                stage = 'Unknown'
                care = 'Maintain proper care and monitoring.'
                fertilizer = 'None'

        # Calculate confidence
        confidence = max(readiness_prob) * 100

        # Calculate days until ready (if not ready)
        if not is_ready:
            ready_records = processed_df[
                (processed_df['Seed_Type'] == seed_type) &
                (processed_df['Ready_to_Sell'] == 1)
            ]
            if not ready_records.empty:
                min_ready_age = ready_records['Age_Weeks'].min()
                days_until_ready = max(0, (min_ready_age - age_weeks) * 7)
            else:
                days_until_ready = 0
        else:
            days_until_ready = 0

        # Weekly growth rate
        weekly_growth = height_in / max(1, age_weeks)

        return {
            'ready_to_sell': bool(is_ready),
            'confidence': round(confidence, 2),
            'readiness_probability': {
                'not_ready': round(readiness_prob[0] * 100, 2),
                'ready': round(readiness_prob[1] * 100, 2)
            },
            'stage_description': stage,
            'care_instructions': care,
            'recommended_fertilizer': fertilizer,
            'estimated_days_until_ready': int(days_until_ready),
            'actual_height': round(height_in, 2),
            'weekly_growth_rate': round(weekly_growth, 2),
            'age_weeks': age_weeks,
            'seed_type': seed_type,
            'soil_type': soil_type
        }

    except Exception as e:
        return {'error': f'Prediction failed: {str(e)}'}

# Test the prediction function
print("\n" + "="*60)
print("🧪 TESTING PREDICTION FUNCTION")
print("="*60)

test_cases = [
    {'seed_type': 'Mango', 'age_weeks': 15, 'soil_type': 'Loam Soil', 'height_in': 13.5},
    {'seed_type': 'Avocado', 'age_weeks': 30, 'soil_type': 'Sandy Soil', 'height_in': 35.5},
    {'seed_type': 'Cacao', 'age_weeks': 10, 'soil_type': 'Clay Soil', 'height_in': 10.5},
]

for i, test in enumerate(test_cases, 1):
    print(f"\n📝 Test Case {i}:")
    print(f"   Input: {test}")
    result = predict_plant_readiness(**test)
    print(f"   Result:")
    for key, value in result.items():
        print(f"     {key}: {value}")

# ============================================================================
#                        CELL 9: RETRAIN MODEL WITH NEW DATA
# ============================================================================
"""
WHAT THIS DOES:
  Retrains the model with NEW data from your Laravel system.
  This allows the model to LEARN from actual plant progress records
  entered by owners/admins.

HOW IT WORKS:
  1. Export new plant progress data from Laravel (as CSV)
  2. Load and combine with original dataset
  3. Retrain the model with combined data
  4. Export updated models

IMPORTANT:
  - The model DOES NOT automatically learn from new data
  - You must manually retrain periodically (weekly/monthly)
  - More data = Better predictions!
"""
def load_new_data_from_laravel(new_data_path):
    """
    Load new plant progress data exported from Laravel system.

    Expected CSV format (from Laravel export):
    - Seed_Type: Plant type (Mango, Avocado, etc.)
    - Age_Weeks: Age in weeks (calculated from date_planted)
    - Soil_Type: Soil type (Loam Soil, Sandy Soil, etc.)
    - Avg_Height_in: Actual measured height in inches (from progress records)
    - Ready_to_Sell: 1 if ready, 0 if not (based on actual sales/status)
    - Stage_Description: Growth stage
    - Care_Instructions: Care recommendations
    - Fertilizer: Fertilizer used

    To export from Laravel, create a command:
    php artisan export:plant-progress-data
    """
    try:
        new_df = pd.read_csv(new_data_path)
        print(f"✓ New data loaded: {len(new_df)} records")
        print(f"✓ Columns: {list(new_df.columns)}")

        # Validate required columns
        required_cols = ['Seed_Type', 'Age_Weeks', 'Soil_Type', 'Avg_Height_in', 'Ready_to_Sell']
        missing_cols = [col for col in required_cols if col not in new_df.columns]

        if missing_cols:
            print(f"❌ Missing required columns: {missing_cols}")
            return None

        # Check for missing values in critical columns
        critical_missing = new_df[required_cols].isnull().sum()
        if critical_missing.any():
            print(f"⚠️ Missing values in critical columns:")
            print(critical_missing[critical_missing > 0])
            # Remove rows with missing critical data
            new_df = new_df.dropna(subset=required_cols)
            print(f"✓ Removed rows with missing data. Remaining: {len(new_df)} records")

        return new_df
    except Exception as e:
        print(f"❌ Error loading new data: {str(e)}")
        return None


def combine_datasets(original_df, new_df):
    """
    Combine original dataset with new data from Laravel.
    Removes duplicates and ensures consistent format.
    """
    print("\n" + "="*60)
    print("COMBINING DATASETS")
    print("="*60)

    # Ensure both have same columns
    common_cols = list(set(original_df.columns) & set(new_df.columns))
    original_df = original_df[common_cols]
    new_df = new_df[common_cols]

    # Combine datasets
    combined_df = pd.concat([original_df, new_df], ignore_index=True)
    print(f"✓ Combined: {len(original_df)} original + {len(new_df)} new = {len(combined_df)} total")

    # Remove duplicates (same Seed_Type, Age_Weeks, Soil_Type, Avg_Height_in)
    before_dedup = len(combined_df)
    combined_df = combined_df.drop_duplicates(
        subset=['Seed_Type', 'Age_Weeks', 'Soil_Type', 'Avg_Height_in'],
        keep='last'  # Keep newer records if duplicates exist
    )
    after_dedup = len(combined_df)

    if before_dedup != after_dedup:
        print(f"✓ Removed {before_dedup - after_dedup} duplicate records")

    print(f"✓ Final dataset size: {len(combined_df)} records")

    return combined_df


def retrain_model_with_new_data(original_df, new_data_path=None):
    """
    Retrain the model with new data from Laravel system.

    Steps:
    1. Load new data (if path provided)
    2. Combine with original dataset
    3. Retrain model
    4. Evaluate performance
    5. Export updated models
    """
    print("\n" + "="*70)
    print("🔄 RETRAINING MODEL WITH NEW DATA")
    print("="*70)

    # Update global variables
    global rf_model, le_seed, le_soil, processed_df

    # Step 1: Load new data
    if new_data_path:
        new_df = load_new_data_from_laravel(new_data_path)
        if new_df is None:
            print("❌ Failed to load new data. Using original dataset only.")
            combined_df = original_df.copy()
        else:
            # Step 2: Combine datasets
            combined_df = combine_datasets(original_df, new_df)
    else:
        print("ℹ️ No new data path provided. Using original dataset.")
        combined_df = original_df.copy()

    # Step 3: Preprocess combined data
    print("\n📊 Preprocessing combined dataset...")
    X_new, y_new, encoders_new = preprocess_data(combined_df)

    if X_new is None:
        print("❌ Preprocessing failed!")
        return None

    le_seed_new, le_soil_new, processed_df_new = encoders_new

    # Step 4: Split data
    print("\n📊 Splitting data for training...")
    X_train_new, X_test_new, y_train_new, y_test_new = split_data(X_new, y_new)

    # Step 5: Retrain model
    print("\n🌲 Retraining Random Forest model...")
    rf_model_new = train_model(X_train_new, y_train_new)

    # Step 6: Evaluate new model
    print("\n📈 Evaluating retrained model...")
    y_pred_new = rf_model_new.predict(X_test_new)
    accuracy_new = accuracy_score(y_test_new, y_pred_new)

    print("\n" + "="*60)
    print("RETRAINED MODEL PERFORMANCE")
    print("="*60)
    print(f"Accuracy: {accuracy_new:.4f} ({accuracy_new*100:.2f}%)")
    print(f"Training samples: {len(X_train_new)}")
    print(f"Test samples: {len(X_test_new)}")

    # Compare with original model (if available)
    if 'rf_model' in globals():
        y_pred_old = rf_model.predict(X_test_new)
        accuracy_old = accuracy_score(y_test_new, y_pred_old)
        improvement = accuracy_new - accuracy_old
        print(f"\n📊 Comparison with Original Model:")
        print(f"   Original Accuracy: {accuracy_old:.4f} ({accuracy_old*100:.2f}%)")
        print(f"   New Accuracy:      {accuracy_new:.4f} ({accuracy_new*100:.2f}%)")
        if improvement > 0:
            print(f"   ✅ Improvement: +{improvement:.4f} (+{improvement*100:.2f}%)")
        elif improvement < 0:
            print(f"   ⚠️ Decrease: {improvement:.4f} ({improvement*100:.2f}%)")
        else:
            print(f"   ➡️ No change")

    # Step 7: Export updated models
    print("\n💾 Exporting updated models...")
    try:
        joblib.dump(rf_model_new, 'rf_readiness_model.pkl')
        joblib.dump(le_seed_new, 'label_encoder_seed.pkl')
        joblib.dump(le_soil_new, 'label_encoder_soil.pkl')

        print("✅ Models exported successfully!")
        print("   - rf_readiness_model.pkl")
        print("   - label_encoder_seed.pkl")
        print("   - label_encoder_soil.pkl")
        print("\n💡 Next steps:")
        print("   1. Download these files from Colab")
        print("   2. Replace files in app/Services/ML/ directory")
        print("   3. Restart Flask API to load new models")

    except Exception as e:
        print(f"❌ Error exporting models: {str(e)}")

    rf_model = rf_model_new
    le_seed = le_seed_new
    le_soil = le_soil_new
    processed_df = processed_df_new

    return rf_model_new, le_seed_new, le_soil_new
