class UserModel {
  final int id;
  final String name;
  final String email;
  final String? fullName;
  final String? phone;
  final String? address;
  final String? location;
  final bool profileCompleted;
  
  UserModel({
    required this.id,
    required this.name,
    required this.email,
    this.fullName,
    this.phone,
    this.address,
    this.location,
    required this.profileCompleted,
  });
  
  factory UserModel.fromJson(Map<String, dynamic> json) {
    return UserModel(
      id: json['id'] as int,
      name: json['name'] as String,
      email: json['email'] as String,
      fullName: json['full_name'] as String?,
      phone: json['phone'] as String?,
      address: json['address'] as String?,
      location: json['location'] as String?,
      profileCompleted: (json['profile_completed'] == 1 || 
                         json['profile_completed'] == true ||
                         json['profile_completed'] == '1'),
    );
  }
  
  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      'email': email,
      'full_name': fullName,
      'phone': phone,
      'address': address,
      'location': location,
      'profile_completed': profileCompleted,
    };
  }
}

